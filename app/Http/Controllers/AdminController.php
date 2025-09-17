<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class AdminController extends Controller
{
    public function dashboard()
    {
        $transaksis = Transaksi::with(['customer', 'petani', 'barang'])->orderBy('created_at', 'desc')->get();
        return view('admin.dashboard', compact('transaksis'));
    }
    
    
}
