@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Dashboard Admin</h2>
    

<a href="{{ route('transaksi.historiAdmin') }}" class="btn btn-primary">Lihat Semua Riwayat</a>
</div>
@endsection
