@extends('layouts.app')

@section('title', 'Login Admin | Rekayasa Web SI UNPAM')

@push('styles')
<style>
    .login-wrapper {
        min-height: 100vh;
        background: linear-gradient(rgba(27, 67, 50, 0.78), rgba(20, 51, 38, 0.85)),
                    url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }
    .login-card {
        width: 100%;
        max-width: 420px;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 2.5rem 2rem;
        box-shadow: 0 20px 40px rgba(0,0,0,0.25);
    }
</style>
@endpush

@section('content')
<div class="login-wrapper">
    <div class="login-card">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary mb-1" style="color: #1b4332 !important;">Login</h3>
            <p class="text-muted small">Masuk untuk mengelola Data Koleksi Fashion</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold small">Username</label>
                <input type="text" name="username" id="username" class="form-control form-control-lg fs-6 @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold small">Password</label>
                <input type="password" name="password" id="password" class="form-control form-control-lg fs-6 @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary btn-lg fs-6 fw-semibold" style="background-color: #0d6efd;">
                    Login
                </button>
            </div>

            <div class="text-center">
                <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left"></i> Kembali ke Halaman Depan
                </a>
            </div>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <small class="text-muted fw-medium">Rekayasa Web | SI UNPAM</small>
        </div>
    </div>
</div>
@endsection
