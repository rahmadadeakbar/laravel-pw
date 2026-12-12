@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <main class="auth-container">
        <section class="card">
            <h1>Buat akun</h1>
            <p class="subtitle">Daftar untuk mulai mengelola data mahasiswa.</p>

            @if ($errors->any())
                <ul class="error-list" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form class="form-grid" method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="field">
                    <label for="name">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required>
                </div>
                <div class="field">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                </div>
                <button class="button button-full" type="submit">Daftar</button>
            </form>

            <p class="form-footer">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </section>
    </main>
@endsection
