<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kampus CRUD') - {{ config('app.name', 'Kampus CRUD') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ auth()->check() ? route('mahasiswa.index') : route('login') }}">Kampus CRUD</a>
        @auth
            <div class="topbar-actions">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button button-secondary" type="submit">Keluar</button>
                </form>
            </div>
        @endauth
    </header>

    @if (session('status'))
        <div class="container">
            <div class="notice" role="status">{{ session('status') }}</div>
        </div>
    @endif

    @yield('content')
</body>
</html>
