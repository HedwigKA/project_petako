@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100 bg-light">
    <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
        <h2 class="text-center mb-4">Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com" required autofocus>
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" required>
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Remember Me</label>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>

            <div class="d-grid mb-3">
                <button type="button" class="btn btn-outline-secondary d-flex align-items-center justify-content-center">
                    <svg class="me-2" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M21.35 11.1h-9.16v2.85h5.3c-.23 1.3-1.2 2.4-2.4 2.8v2.3h3.9c2.3-2.1 3.5-5.1 3.5-8.15 0-.6-.05-1.2-.15-1.75z"
                            fill="#4285F4" />
                        <path
                            d="M12.2 22c2.9 0 5.3-.95 7.05-2.55l-3.9-3.1c-1.05.7-2.4 1.1-3.85 1.1-2.95 0-5.45-2-6.35-4.7H1.9v2.95C3.6 19.9 7.6 22 12.2 22z"
                            fill="#34A853" />
                        <path
                            d="M5.85 13.25c-.2-.55-.3-1.15-.3-1.75s.1-1.2.3-1.75V6.8H1.9c-.6 1.2-.95 2.5-.95 3.95s.35 2.75.95 3.95l3.95-3.45z"
                            fill="#FBBC05" />
                        <path
                            d="M12.2 4.5c1.6 0 3.05.55 4.2 1.6l3.15-3.15C17.5 1.15 14.95 0 12.2 0 7.6 0 3.6 2.1 1.9 5.35l3.95 3.45c.9-2.65 3.4-4.7 6.35-4.7z"
                            fill="#EA4335" />
                    </svg>
                    Continue with Google
                </button>
            </div>

            <p class="text-center small">Already Have An Account? <a href="{{ route('login') }}" class="text-primary">Log In</a></p>
        </form>
    </div>
</div>
@endsection
