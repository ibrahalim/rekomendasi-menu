<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\TransactionsImport;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::orderBy('tanggal', 'desc')->get();

        return view('transaksi.index', compact('transactions'));
    }
    
    public function uploadForm()
    {
        return view('transaksi.upload');
    }

    public function uploadExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new TransactionsImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data transaksi berhasil diupload');
    }
}
