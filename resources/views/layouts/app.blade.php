<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') | WARCADE @else WARCADE @endif</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',system-ui,sans-serif}</style>
</head>
<body class="bg-[#0E1116] text-gray-100 min-h-screen flex flex-col antialiased">
<header class="bg-[#171B22] border-b border-[#2A3140]">
    <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg">
            <span class="w-8 h-8 rounded-lg bg-emerald-400 inline-block"></span> WARCADE
        </a>
        <nav class="flex flex-wrap items-center gap-5 text-sm font-medium text-gray-400">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-emerald-400 font-semibold' : 'hover:text-white' }}">Beranda</a>
            <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog', 'games.show') ? 'text-emerald-400 font-semibold' : 'hover:text-white' }}">Katalog</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.games.index') }}" class="{{ request()->routeIs('admin.games.*') ? 'text-emerald-400 font-semibold' : 'hover:text-white' }}">Kelola Produk</a>
                    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'text-emerald-400 font-semibold' : 'hover:text-white' }}">Kategori</a>
                    <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'text-emerald-400 font-semibold' : 'hover:text-white' }}">Laporan</a>
                @else
                    <a href="{{ route('reports.create') }}" class="{{ request()->routeIs('reports.*') ? 'text-emerald-400 font-semibold' : 'hover:text-white' }}">Kirim Laporan</a>
                @endif
            @endauth
        </nav>
        <div class="flex items-center gap-3 text-sm">
            @auth
                <span class="text-gray-400 hidden sm:inline">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg border border-[#2A3140] hover:bg-[#1F2430]">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg border border-[#2A3140] hover:bg-[#1F2430]">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-emerald-400 text-[#06281C] font-semibold hover:bg-emerald-300">Daftar</a>
            @endauth
        </div>
    </div>
</header>

<main class="flex-1">
    <div class="max-w-6xl mx-auto px-4 pt-6 space-y-3">
        @if (session('success'))
            <div class="rounded-lg bg-emerald-900/40 border border-emerald-500/40 text-emerald-300 px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-lg bg-red-900/40 border border-red-500/40 text-red-300 px-4 py-3 text-sm">{{ session('error') }}</div>
        @endif
    </div>
    @yield('content')
</main>

<footer class="bg-[#171B22] border-t border-[#2A3140] mt-12">
    <div class="max-w-6xl mx-auto px-4 py-6 flex flex-wrap justify-between gap-2 text-sm text-gray-400">
        <span>&copy; {{ date('Y') }} WARCADE</span>
        <span>itch.io &bull; GitHub</span>
    </div>
</footer>
</body>
</html>
