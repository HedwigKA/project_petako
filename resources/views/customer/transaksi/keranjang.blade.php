@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Keranjang Anda</h1>

    @foreach($transaksis as $transaksi)
        <div class="card mb-3">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="{{ asset('storage/' . $transaksi->barang->gambar) }}" class="img-fluid rounded-start" alt="{{ $transaksi->barang->nama }}">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">{{ $transaksi->barang->nama }}</h5>
                        <p class="card-text">Rp{{ number_format($transaksi->barang->harga, 0, ',', '.') }}</p>
                        <p class="card-text">Jumlah: {{ $transaksi->jumlah }}</p>

                      
                         <form action="{{ route('transaksi.bayar', $transaksi->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Bayar transaksi ini?')">
                                    Bayar
                                </button>
                            </form>

                            
                            <form action="{{ route('transaksi.batalkan', $transaksi->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Batalkan transaksi ini?')">
                                    Batal
                                </button>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
