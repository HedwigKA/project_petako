@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Selamat Datang, {{ Auth::user()->username }}</h1>

        <form action="{{ route('home') }}" method="GET" class="mb-3">
            <input type="text" name="search" placeholder="Cari barang..." value="{{ request('search') }}">
            <button type="submit">Cari</button>
        </form>
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('transaksi.keranjang') }}">
                <img src="{{ asset('storage/gambar/troleey.png') }}" alt="Keranjang" style="width: 40px; height: 40px;">
            </a>
        </div>

        <h2>Daftar Barang</h2>
        <div class="row">
            @foreach($barangs as $barang)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <img src="{{ asset('storage/' . $barang->gambar) }}" class="card-img-top" alt="{{ $barang->nama }}"
                            style="height: 400px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $barang->nama }}</h5>
                            <p class="card-text">Harga: Rp{{ number_format($barang->harga, 0, ',', '.') }}</p>

                            <!-- Tombol menuju halaman detail barang -->
                            <a href="{{ route('barang.show', $barang->id) }}" class="btn btn-primary">Lihat Detail</a>
                        </div>
                    </div>
                </div>

            @endforeach
        </div>

        <a href="{{ route('transaksi.historiCustomer') }}" class="btn btn-primary">Lihat Riwayat Transaksi</a>
    </div>
@endsection