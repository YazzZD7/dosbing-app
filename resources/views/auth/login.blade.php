@extends('layouts.app')

@section('title', 'Login')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1 class="text-center mb-4">Sistem Pengajuan Dosen Pembimbing</h1>
            <p class="text-center text-muted mb-4">Universitas Widyatama</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="auth-form">
            @csrf
            
            <div class="form-group mb-3">
                <label for="email" class="form-label">NPM / Email Address</label>
                <input type="text" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="Masukkan NPM atau Email">
                @error('email')
                    <span class="error-message text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="••••••••">
                @error('password')
                    <span class="error-message text-danger small">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group checkbox-group mb-4">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember">
                    <span>Ingat Saya</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block w-100">Masuk</button>
        </form>

        <div class="auth-footer mt-4 text-center">
            <p class="text-danger small font-weight-bold">
                *Jika belum punya akun tolong konfirmasi kepada bagian akademik.
            </p>
        </div>
    </div>
</div>
@endsection
