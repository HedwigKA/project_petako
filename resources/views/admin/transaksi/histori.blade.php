@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Semua Riwayat Transaksi</h2>

    @if($transaksis->isEmpty())
        <p>Tidak ada transaksi.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Customer</th>
                    <th>Petani</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $transaksi)
                <tr>
                    <td>{{ $transaksi->barang->nama_barang }}</td>
                    <td>{{ $transaksi->jumlah }}</td>
                    <td>Rp{{ number_format($transaksi->total_harga) }}</td>
                    <td>{{ $transaksi->status }}</td>
                    <td>{{ $transaksi->customer->nama }}</td>
                    <td>{{ $transaksi->petani->nama }}</td>
                    <td>{{ $transaksi->created_at->format('d M Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
