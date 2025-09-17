@extends('layouts.app')

@section('content')
<h2>Barang Dagangan Saya</h2>

<a href="{{ route('barang.create') }}">Tambah Barang</a>

@foreach($barangs as $barang)
    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        <img src="{{ asset('storage/' . $barang->gambar) }}" width="100">
        <h4>{{ $barang->nama_barang }}</h4>
        <p>Harga: Rp {{ number_format($barang->harga, 0, ',', '.') }}</p>
        <p>Stok: {{ $barang->quantity }}</p>
        <p>{{ $barang->deskripsi }}</p>
    </div>
@endforeach
@endsection
