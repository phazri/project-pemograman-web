<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Biodata Mahasiswa')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @auth
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('biodata.index') }}" class="brand">
                <span class="brand-mark">D3</span>
                <span class="brand-text">Portal Profil & Biodata Mahasiswa</span>
            </a>
            <div class="topbar-right">
                <span class="user-chip">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </header>
    @endauth

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <span>Portal Profil & Biodata Mahasiswa Diploma III</span>
        <span>UTS Pemrograman Web</span>
    </footer>
</body>
</html>
