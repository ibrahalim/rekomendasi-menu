<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\MonthlyRecommendation;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecommendationController extends Controller
{
    // ==============================
    // 1. HALAMAN DASHBOARD / VIEW
    // ==============================
    public function index()
    {
        // Ambil rekomendasi terbaru
        $rekomendasi = MonthlyRecommendation::with([
            'menuTopDaging',
            'menuTopJeroan',
            'menuBottomDaging',
            'menuBottomJeroan'
        ])->latest()->first();

        // Default value agar tidak error di View jika data kosong
        $chartLabels = [];
        $chartDataDaging = [];
        $chartDataJeroan = [];
        $transactions = collect();

        if ($rekomendasi) {
            $bulan = $rekomendasi->bulan; // ex: 2024-06

            // Ambil transaksi bulan itu
            $transactions = Transaction::where('tanggal', 'like', $bulan . '%')->get();

            // Ambil semua menu urut abjad
            $allMenus = Menu::orderBy('nama_menu')->get();

            // Label grafik = semua nama menu
            $chartLabels = $allMenus->pluck('nama_menu')->toArray();

            // Buat array default 0 seukuran jumlah menu
            $chartDataDaging = array_fill(0, count($allMenus), 0);
            $chartDataJeroan = array_fill(0, count($allMenus), 0);

            // Hitung penjualan per menu untuk grafik (frekuensi base)
            foreach ($transactions as $t) {
                // Cek Menu Daging
                if ($t->menu_daging_id) {
                    $index = $allMenus->pluck('id')->search($t->menu_daging_id);
                    if ($index !== false) {
                        $chartDataDaging[$index] += $t->jumlah_box;
                    }
                }

                // Cek Menu Jeroan
                if ($t->menu_jeroan_id) {
                    $index = $allMenus->pluck('id')->search($t->menu_jeroan_id);
                    if ($index !== false) {
                        $chartDataJeroan[$index] += $t->jumlah_box;
                    }
                }
            }
        }

            // ==============================
            // FILTER MENU YANG TIDAK TERJUAL
            // ==============================

            $filteredLabels = [];
            $filteredDaging = [];
            $filteredJeroan = [];

            foreach ($chartLabels as $i => $label) {
                $total = $chartDataDaging[$i] + $chartDataJeroan[$i];

                // HANYA masukkan menu yang pernah terjual
                if ($total > 0) {
                    $filteredLabels[] = $label;
                    $filteredDaging[] = $chartDataDaging[$i];
                    $filteredJeroan[] = $chartDataJeroan[$i];
                }
            }

            // Override data chart
            $chartLabels = $filteredLabels;
            $chartDataDaging = $filteredDaging;
            $chartDataJeroan = $filteredJeroan;

                    // RETURN VIEW
                    return view('dashboard.index', compact(
                        'rekomendasi',
                        'transactions',
                        'chartLabels',
                        'chartDataDaging',
                        'chartDataJeroan'
                    ));
                }

    // ==============================
    // 1b. HALAMAN HISTORI REKOMENDASI
    // ==============================
    public function histori()
    {
        // Ambil semua histori rekomendasi, terbaru di atas
        $histori = MonthlyRecommendation::with([
            'menuTopDaging',
            'menuTopJeroan',
            'menuBottomDaging',
            'menuBottomJeroan'
        ])->orderBy('bulan', 'desc')->get();

        return view('rekomendasi.histori', compact('histori'));
    }

    // ==============================
    // 2. PROSES GENERATE REKOMENDASI
    // ==============================
   public function generate(Request $request)
    {
        if (!$request->bulan) {
            return "Parameter ?bulan=2024-06";
        }

        list($tahun, $bulan) = explode('-', $request->bulan);
            $formatBulan = "$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT);

        // --- ANALISIS TOP & BOTTOM ---
        $topDaging = $this->getMenuRank($tahun, $bulan, 'daging', 'desc');
        $topJeroan = $this->getMenuRank($tahun, $bulan, 'jeroan', 'desc');
        $bottomDaging = $this->getMenuRank($tahun, $bulan, 'daging', 'asc');
        $bottomJeroan = $this->getMenuRank($tahun, $bulan, 'jeroan', 'asc');

        // Validasi data kosong
        if (!$topDaging || !$bottomJeroan) {
            return back()->with('error', 'Data penjualan bulan ' . $formatBulan . ' tidak cukup untuk analisis.');
        }

        //rule base
        // Ambil nama menu untuk teks strategi
        $namaTopDaging = Menu::find($topDaging->menu_daging_id)->nama_menu ?? 'Daging';
        $namaTopJeroan = Menu::find($topJeroan->menu_jeroan_id)->nama_menu ?? 'Jeroan';
        $namaBottomDaging = Menu::find($bottomDaging->menu_daging_id)->nama_menu ?? 'Daging Lain';
        $namaBottomJeroan = Menu::find($bottomJeroan->menu_jeroan_id)->nama_menu ?? 'Jeroan Lain';

        // Bundle rekomendasi
        $bundle = [
            'paket_1' => "Paket Puas ($namaTopDaging + $namaBottomJeroan)",
            'paket_2' => "Paket Hemat ($namaBottomDaging + $namaTopJeroan)",
            'alasan' => "Mengkombinasikan $namaTopDaging (Laris) dengan $namaBottomJeroan (Kurang Laku) untuk memaksimalkan stok."
        ];

        // Simpan ke DB
        MonthlyRecommendation::updateOrCreate(
            ['bulan' => $formatBulan],
            [
                'top_daging_id' => $topDaging->menu_daging_id,
                'top_jeroan_id' => $topJeroan->menu_jeroan_id,
                'bottom_daging_id' => $bottomDaging->menu_daging_id,
                'bottom_jeroan_id' => $bottomJeroan->menu_jeroan_id,
                'rekomendasi_bundle' => $bundle,
                'status' => 'active'
            ]
        );

        // Redirect kembali ke index
        return redirect()->route('dashboard.index')->with('success', 'Rekomendasi berhasil dibuat!');
    }

    // Helper Function biar kodingan generate lebih pendek
    private function getMenuRank($tahun, $bulan, $kategori, $order) {
        return Transaction::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->select('menu_' . $kategori . '_id', DB::raw('sum(jumlah_box) as total'))
            ->groupBy('menu_' . $kategori . '_id')
            ->orderBy('total', $order)
            ->first();
    }
}
