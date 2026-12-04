@extends('layouts.app')

@section('title', 'Masuk — Portal Biodata')

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-head">
            <span class="brand-mark brand-mark-lg">D3</span>
            <h1>Portal Biodata Mahasiswa</h1>
            <p>Diploma III &mdash; silakan masuk untuk mengelola biodata.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Login gagal.</strong> Periksa kembali email dan password Anda.
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="form-stack">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       placeholder="nama@email.com" autocomplete="username" required autofocus>
                @error('email')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password"
                       placeholder="Masukkan password" autocomplete="current-password" required>
                @error('password')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                <span>Ingat sesi saya</span>
            </label>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <p class="auth-hint">Akun demo: <code>mahasiswa@example.com</code> / <code>password123</code></p>
    </div>
</div>
@endsection
