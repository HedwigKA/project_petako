@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Histori Transaksi Anda</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Status Transaksi</th>
                <th>Status Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $transaksi)
                <tr>
                    <td>{{ $transaksi->barang->nama_barang }}</td>
                    <td>{{ $transaksi->jumlah }}</td>
                    <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($transaksi->status) }}</td>
                    <td>
                        {{ $transaksi->pembayaran ? ucfirst($transaksi->pembayaran->status) : 'Belum Bayar' }}
                    </td>
                    <td>
                        @if(!$transaksi->pembayaran)
                            <a href="{{ route('pembayaran.form', $transaksi->id) }}" class="btn btn-sm btn-primary">Bayar</a>
                        @else
                            <span class="text-success">Sudah Dibayar</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
