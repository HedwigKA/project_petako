 @extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>{{ isset($barang) ? 'Edit' : 'Tambah' }} Barang</h2>
    </div>

    <form action="{{ isset($barang) ? route('barang.update', $barang->id) : route('barang.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($barang)) @method('PUT') @endif

        
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Produk</label>
            <input type="text" name="nama" id="nama" class="form-control @error('nama_barang') is-invalid @enderror" placeholder="Nama Produk" value="{{ old('nama_barang', $barang->nama ?? '') }}" required>
            @error('nama_barang') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        
        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror" placeholder="Harga Produk" value="{{ old('harga', $barang->harga ?? '') }}" required>
            @error('harga') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        
        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control @error('stok') is-invalid @enderror" placeholder="Jumlah Stok" value="{{ old('stok', $barang->stok ?? '') }}" required>
            @error('stok') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

       
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Produk</label>
            <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror">
            @if(isset($barang) && $barang->gambar)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $barang->gambar) }}" width="100">
                </div>
            @endif
            @error('gambar') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        {{-- Product Description --}}
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Product Description</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Deskripsi Produk">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ route('barang.index') }}" class="btn btn-secondary me-2">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ isset($barang) ? 'Update' : 'Submit' }}</button>
        </div>
    </form>
</div>
@endsection 

