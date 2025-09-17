<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Petako</title>

  {{-- Bootstrap CSS --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  {{-- Custom CSS (kalau ada) --}}
</head>
<body class="d-flex flex-column min-vh-100">

  {{-- Navbar --}}
  @include('partials.navbar')

  {{-- Konten dinamis --}}
  <main class="flex-fill py-4">
    @yield('content')
  </main>

  {{-- Footer --}}
  <footer style="background-color: #9EE68F;" class="text-dark text-center py-3 mt-auto">
    <div class="container">
      <small>&copy; 2025 Petako. All rights reserved.</small>
    </div>
  </footer>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
