<?php

namespace App\Imports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TransactionsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Transaction([
            'tanggal'  => $row['tanggal'],
            'menu'     => $row['menu'],
            'kategori' => strtolower($row['kategori']),
            'jumlah'   => $row['jumlah'],
        ]);
    }
}
