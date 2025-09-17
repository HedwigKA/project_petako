@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Selamat Datang, {{ auth()->user()->nama }}</h2>
    

    <a href="{{ route('barang.index') }}" class="btn btn-success">Kelola Toko</a>
    <a href="{{ route('transaksi.historiPetani') }}" class="btn btn-primary">Lihat Riwayat Penjualan</a>

</div>
@endsection
