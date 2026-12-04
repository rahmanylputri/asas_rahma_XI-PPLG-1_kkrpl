<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - PPLG SMKN 4 Tasikmalaya</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav>
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
        <div class="menu">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('guru') }}">Data Guru</a>
            <a href="{{ route('about') }}">About</a>
        </div>
    </nav>

    @yield('content')
</body>
</html>