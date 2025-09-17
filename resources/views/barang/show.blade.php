@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="row">

    <div class="col-md-6">
      <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama }}" class="img-fluid rounded">
    </div>


    <div class="col-md-6">
      <h1>{{ $barang->nama }}</h1>
      <p class="text-muted">{{ $barang->kategori->nama ?? 'Kategori' }}</p>

      <div class="mb-3">
      <span class="fw-bold fs-4">Rp {{ number_format($barang->harga, 0, ',', '.') }}/kg</span>
      </div>

      <p>{{ $barang->deskripsi }}</p>




      <form action="{{ route('customer.beli', $barang->id) }}" method="POST" class="d-flex align-items-center gap-2">
      @csrf
      <div class="input-group w-25">
        <button type="button" class="btn btn-outline-secondary" onclick="kurangi()">-</button>
        <input type="number" name="jumlah" value="1" min="1" class="form-control text-center" id="quantityInput">
        <button type="button" class="btn btn-outline-secondary" onclick="tambah()">+</button>
      </div>
      <button type="submit" class="btn btn-success">Add to Cart</button>
      </form>
    </div>
    </div>
  </div>

  <script>
    function kurangi() {
    var input = document.getElementById('quantityInput');
    if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
    }

    function tambah() {
    var input = document.getElementById('quantityInput');
    input.value = parseInt(input.value) + 1;
    }
  </script>
@endsection