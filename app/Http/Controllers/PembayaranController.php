<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function form($idTransaksi)
    {
        $transaksi = Transaksi::findOrFail($idTransaksi);
        return view('pembayaran.form', compact('transaksi'));
    }

    public function simpan(Request $request, $idTransaksi)
    {
        $request->validate([
            'metode' => 'required|string',
            'bukti_pembayaran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $transaksi = Transaksi::findOrFail($idTransaksi);
        $path = null;

        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')->store('bukti', 'public');
        }

        Pembayaran::create([
            'transaksi_id' => $transaksi->id,
            'metode' => $request->metode,
            'bukti_pembayaran' => $path,
            'status' => 'menunggu',
        ]);

        $transaksi->status = 'menunggu pembayaran';
        $transaksi->save();

        return redirect()->route('transaksi.customer')->with('success', 'Bukti pembayaran berhasil dikirim.');
    }
}
?>
