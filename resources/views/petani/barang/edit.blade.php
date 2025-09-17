@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ isset($barang) ? 'Edit' : 'Tambah' }} Barang</h2>

    <form action="{{ isset($barang) ? route('barang.update', $barang->id) : route('barang.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($barang)) @method('PUT') @endif

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="{{ $barang->nama_barang ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required>{{ $barang->deskripsi ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $barang->harga ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ $barang->stok ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
            @if(isset($barang) && $barang->gambar)
                <img src="{{ asset('storage/' . $barang->gambar) }}" width="100" class="mt-2">
            @endif
        </div>

        <button class="btn btn-success">{{ isset($barang) ? 'Update' : 'Simpan' }}</button>
    </form>
</div>
@endsection
