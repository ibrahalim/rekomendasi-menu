<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AqiqahImportSeeder extends Seeder
{
    public function run()
    {
        $csvFile = base_path('database/data/data_aqiqah.csv');

        if (!file_exists($csvFile)) {
            $this->command->error("CSV tidak ditemukan");
            return;
        }

        $handle = fopen($csvFile, "r");
        // deteksi delimiter
        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';

        // skip header
        fgetcsv($handle, 0, $delimiter);

        DB::beginTransaction();

        try {
            $row = 0;
            while (($data = fgetcsv($handle, 2000, $delimiter)) !== false) {
            $row++;

            // DEBUG: lihat isi CSV per baris
            $this->command->info("Row $row: " . json_encode($data));

            $tanggalRaw = trim($data[0] ?? '');
            $menuDaging = trim($data[3] ?? '');
            $menuJeroan = trim($data[4] ?? '');
            $jumlah     = (int) preg_replace('/[^0-9]/', '', $data[6] ?? 0);

            // parsing tanggal khusus format Indonesia
            try {
                $tanggal = Carbon::createFromFormat('d/m/Y', $tanggalRaw)->format('Y-m-d');
            } catch (\Exception $e) {
                $this->command->warn("Baris $row: tanggal tidak valid ($tanggalRaw)");
                continue;
            }


            if (!empty($menuDaging) && $jumlah > 0) {
                Transaction::create([
                    'tanggal'  => $tanggal,
                    'menu'     => strtoupper($menuDaging),
                    'kategori' => 'daging',
                    'jumlah'   => $jumlah,
                ]);
            }

            if (!empty($menuJeroan) && $jumlah > 0) {
                Transaction::create([
                    'tanggal'  => $tanggal,
                    'menu'     => strtoupper($menuJeroan),
                    'kategori' => 'jeroan',
                    'jumlah'   => $jumlah,
                ]);
            }
        }


            DB::commit();
            fclose($handle);
            $this->command->info('IMPORT CSV AQIQAH BERHASIL');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Gagal import: ' . $e->getMessage());
        }
    }
}
