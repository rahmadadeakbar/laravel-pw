@extends('layouts.app')

@section('title', $formTitle)

@section('content')
    <main class="auth-container">
        <section class="card">
            <h1>{{ $formTitle }}</h1>
            <p class="subtitle">Lengkapi informasi mahasiswa di bawah ini.</p>

            @if ($errors->any())
                <ul class="error-list" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form class="form-grid" method="POST" action="{{ $formAction }}">
                @csrf
                @if ($formMethod !== 'POST')
                    @method($formMethod)
                @endif
                <div class="field">
                    <label for="nim">NIM</label>
                    <input id="nim" name="nim" type="text" value="{{ old('nim', $student['nim'] ?? '') }}" required>
                </div>
                <div class="field">
                    <label for="nama">Nama</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $student['nama'] ?? '') }}" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $student['email'] ?? '') }}" required>
                </div>
                <div class="field">
                    <label for="jurusan">Jurusan</label>
                    <input id="jurusan" name="jurusan" type="text" value="{{ old('jurusan', $student['jurusan'] ?? '') }}" required>
                </div>
                <div class="actions">
                    <button class="button" type="submit">Simpan</button>
                    <a class="button button-secondary" href="{{ route('mahasiswa.index') }}">Batal</a>
                </div>
            </form>
        </section>
    </main>
@endsection
