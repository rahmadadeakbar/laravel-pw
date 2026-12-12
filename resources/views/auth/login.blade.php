@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <main class="auth-container">
        <section class="card">
            <h1>Selamat datang</h1>
            <p class="subtitle">Masuk untuk mengelola data mahasiswa.</p>

            @if ($errors->any())
                <ul class="error-list" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form class="form-grid" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <label><input name="remember" type="checkbox" value="1"> Ingat saya</label>
                <button class="button button-full" type="submit">Masuk</button>
            </form>

            <div class="divider">atau</div>
            <button class="button button-secondary button-full" type="button" data-firebase-login data-firebase-login-url="{{ route('auth.firebase') }}">
                Lanjutkan dengan Google
            </button>
            <p class="firebase-error" data-firebase-error role="alert"></p>
            <p class="form-footer">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        </section>
    </main>
@endsection
