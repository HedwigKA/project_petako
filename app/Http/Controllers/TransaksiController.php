<?php

namespace App\Http\Controllers;
use App\Models\Datadiri;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
   
    public function beli(Request $request, $id)
    {

        $barang = Barang::findOrFail($id);

        if ($barang->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        
        $customer = Datadiri::where('id', Auth::id())
            ->where('role', 'customer')
            ->first();

       
        $petani = Datadiri::where('id', $barang->user_id)
            ->where('role', 'petani')
            ->first();

        if (!$customer || !$petani) {
            return back()->with('error', 'Data customer atau petani tidak ditemukan.');
        }

        $totalHarga = $barang->harga * $request->jumlah;

      
        $transaksi = Transaksi::create([
            'customer_id' => $customer->id, 
            'petani_id' => $petani->id,
            'barang_id' => $barang->id,
            'jumlah' => $request->jumlah,
            'total_harga' => $totalHarga,
            'status' => 'berlangsung',
        ]);

       
        $barang->stok -= $request->jumlah;
        $barang->save();

        // Kirim notifikasi ke petani
        // Notifikasi::create([
        //     'petani_id' => $barang->petani_id,
        //     'customer_id' => Auth::id(),
        //     'pesan' => 'Pesanan baru: ' . $barang->nama . ' (' . $request->jumlah . ' pcs) dari customer.',
        // ]);

        return redirect('/home')->with('success', 'Pesanan berhasil dibuat.');

    }




   
    public function historiCustomer()
    {
        $datadiri = Datadiri::where('id', Auth::id())->first();

        $transaksis = Transaksi::where('customer_id', $datadiri->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.transaksi.histori', compact('transaksis'));
    }

    public function historiPetani()
    {
        $datadiri = Datadiri::where('id', Auth::id())->first();

        $transaksis = Transaksi::where('petani_id', $datadiri->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petani.transaksi.histori', compact('transaksis'));
    }

    public function historiAdmin()
    {
        $transaksis = Transaksi::orderBy('created_at', 'desc')->get();

        return view('admin.transaksi.histori', compact('transaksis'));
    }


    public function batalkan($id)
    {
        $transaksi = Transaksi::where('id', $id)->where('customer_id', Auth::id())->firstOrFail();

        if ($transaksi->status !== 'berlangsung') {
            return back()->with('error', 'Pesanan tidak bisa dibatalkan');
        }

        // Kembalikan stok barang
        $barang = Barang::findOrFail($transaksi->barang_id);
        $barang->stok += $transaksi->jumlah;
        $barang->save();

        // Update status transaksi
        $transaksi->status = 'batal';
        $transaksi->save();

        return back()->with('success', 'Pesanan berhasil dibatalkan');
    }
    public function bayar($id)
    {
        
        $transaksi = Transaksi::where('id', $id)
            ->where('customer_id', Auth::id())
            ->firstOrFail();

        if ($transaksi->status !== 'berlangsung') {
            return back()->with('error', 'Transaksi tidak bisa dibayar');
        }

        
        $transaksi->status = 'selesai';
        $transaksi->save();

        return back()->with('success', 'Transaksi berhasil dibayar');
    }
    public function keranjang()
{
    $customerId = Auth::id();
    $transaksis = Transaksi::where('customer_id', $customerId)
                    ->where('status', 'berlangsung')
                    ->with('barang') // relasi barang
                    ->get();

    return view('customer.transaksi.keranjang', compact('transaksis'));
}

}
