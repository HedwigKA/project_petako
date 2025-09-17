<nav class="navbar navbar-expand-lg" style="background-color: #9EE68F;">
  <div class="container">
    <a class="navbar-brand" href="#">
     <img src="{{ asset('storage/gambar/Screenshot_2025-05-23_082424-removebg-preview-removebg-preview.png') }}" alt="Petako Logo" style="height: 80px;">

    </a>

    @auth
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link text-dark" href="/home">Home</a>
        </li>
        @if (auth()->user()->role === 'petani')
        <li class="nav-item">
          <a class="nav-link text-dark" href="{{ route('barang.index') }}">Kelola Barang</a>
        </li>
        @endif
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-dark">Logout</button>
          </form>
        </li>
      </ul>
    </div>
    @endauth
  </div>
</nav>
