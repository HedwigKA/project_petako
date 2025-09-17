@extends('layouts.app')

@section('content')
<h2>Tambah Barang</h2>
<form method="POST" action="{{ route('barang.store') }}" enctype="multipart/form-data">
    @csrf
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" required>
    
    <label>Harga</label>
    <input type="number" name="harga" required>
    
    <label>Quantity</label>
    <input type="number" name="quantity" required>
    
    <label>Gambar</label>
    <input type="file" name="gambar" required>
    
    <label>Deskripsi</label>
    <textarea name="deskripsi"></textarea>

    <button type="submit">Simpan</button>
</form>
@endsection
