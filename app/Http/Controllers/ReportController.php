<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class ReportController extends Controller
{
    public function penjualan(Request $request)
    {
        $bulan = $request->bulan;

        $transactions = Transaction::where('tanggal', 'like', $bulan . '%')->get();

        // Total rekomendasi
        $totalRekomendasi = $transactions->count();

        // Rekap per menu daging
        $rekapMenu = $transactions
            ->groupBy('daging.nama_menu')
            ->map->count();

        // Data untuk chart
        $labels = $rekapMenu->keys()->values();
        $chartData = $rekapMenu->values();

        // Menu terpopuler
        $menuTerpopuler = $rekapMenu
            ->sortDesc()
            ->keys()
            ->first();

        return view(
            'rekomendasi.laporan.index',
            compact(
                'transactions',
                'bulan',
                'totalRekomendasi',
                'menuTerpopuler',
                'labels',
                'chartData'
            )
        );
    }



    public function exportCSV($bulan)
    {
        $data = Transaction::where('tanggal', 'like', $bulan . '%')->get();

        return response()->streamDownload(function () use ($data) {
            echo "Tanggal,Daging,Jeroan,Jumlah\n";
            foreach ($data as $d) {
                echo "{$d->tanggal},{$d->daging->nama_menu},{$d->jeroan->nama_menu},{$d->jumlah_box}\n";
            }
        }, "laporan_{$bulan}.csv");
    }
}
