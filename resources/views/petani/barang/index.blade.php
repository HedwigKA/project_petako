@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Barang Saya</h2>
    <a href="{{ route('barang.create') }}" class="btn btn-primary mb-3">Tambah Barang</a>

    <table class="table table-bordered">
        <tr>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        @foreach($barangs as $barang)
        <tr>
           <td>
    @if($barang->gambar)
       <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}" width="80">

    @else
        Tidak ada gambar
    @endif
</td>

            <td>{{ $barang->nama_barang }}</td>
            <td>Rp{{ number_format($barang->harga) }}</td>
            <td>{{ $barang->stok }}</td>
            <td>
                <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
