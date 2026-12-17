<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $orgSetting->nama_organisasi ?? 'PC PMII Wonosobo') — Sistem Informasi Manajemen & Kesekretariatan</title>
    <link rel="icon" type="image/png" href="{{ $orgSetting && $orgSetting->logo_path ? asset('storage/' . $orgSetting->logo_path) : asset('images/logo-pmii.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900">
    <!-- Top Identity Strip -->
    <div class="bg-[#071530] text-slate-200 text-xs border-b border-yellow-500/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 text-yellow-400 font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-400"></span>
                    Pergerakan Mahasiswa Islam Indonesia
                </span>
                @if (!empty($orgSetting->periode_aktif))
                    <span class="hidden sm:inline text-slate-400">Periode Khidmat {{ $orgSetting->periode_aktif }}</span>
                @endif
            </div>
            <div class="flex items-center gap-4 text-slate-300">
                @if (!empty($orgSetting->email))
                    <a href="mailto:{{ $orgSetting->email }}" class="hover:text-yellow-400 transition">{{ $orgSetting->email }}</a>
                @endif
                @if (!empty($orgSetting->telepon))
                    <span class="hidden md:inline text-slate-500">|</span>
                    <span class="hidden md:inline">{{ $orgSetting->telepon }}</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="sticky top-0 z-40 bg-[#0A1D42]/95 backdrop-blur-md text-white shadow-lg border-b border-yellow-500/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 py-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <x-pmii-logo class="h-11 w-11 shrink-0 transition-transform duration-300 group-hover:scale-105" />
                    <div class="leading-tight">
                        <div class="font-bold text-base sm:text-lg tracking-tight text-white">
                            {{ $orgSetting->nama_organisasi ?? 'PC PMII Wonosobo' }}
                        </div>
                        <div class="text-[11px] font-medium text-yellow-400 tracking-wider uppercase">
                            Dzikir, Fikir & Amal Sholeh
                        </div>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-1 text-sm font-medium">
                    @php
                        $navLinks = [
                            ['route' => 'home', 'label' => 'Beranda', 'active' => request()->routeIs('home')],
                            ['route' => 'profil', 'label' => 'Profil Organisasi', 'active' => request()->routeIs('profil')],
                            ['route' => 'struktur', 'label' => 'Struktur', 'active' => request()->routeIs('struktur')],
                            ['route' => 'berita.index', 'label' => 'Berita', 'active' => request()->routeIs('berita.*')],
                            ['route' => 'agenda.index', 'label' => 'Agenda Event', 'active' => request()->routeIs('agenda.*')],
                            ['route' => 'kontak', 'label' => 'Kontak', 'active' => request()->routeIs('kontak')],
                        ];
                    @endphp
                    @foreach ($navLinks as $link)
                        <a href="{{ route($link['route']) }}"
                           class="px-3.5 py-2 rounded-lg transition-all {{ $link['active'] ? 'bg-yellow-500 text-[#0A1D42] font-semibold shadow-sm' : 'text-slate-100 hover:bg-white/10 hover:text-yellow-300' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-yellow-500 hover:bg-yellow-400 text-[#0A1D42] font-semibold text-sm transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-yellow-400/70 text-yellow-300 hover:bg-yellow-500 hover:text-[#0A1D42] font-semibold text-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            Login Pengurus
                        </a>
                    @endauth
                </div>

                <button id="mobile-menu-toggle" type="button" class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-200 hover:bg-white/10" aria-label="Buka menu navigasi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden lg:hidden pb-4 border-t border-white/10 pt-3 space-y-1">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="block px-3.5 py-2.5 rounded-lg text-sm font-medium transition {{ $link['active'] ? 'bg-yellow-500 text-[#0A1D42] font-semibold' : 'text-slate-100 hover:bg-white/10' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <div class="pt-2 border-t border-white/10">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-lg bg-yellow-500 text-[#0A1D42] font-semibold text-sm text-center">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block px-3.5 py-2.5 rounded-lg border border-yellow-400 text-yellow-300 font-semibold text-sm text-center">
                            Login Pengurus
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if (session('success') || session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4">
            @if (session('success'))
                <div data-auto-dismiss class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center justify-between shadow-sm">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div data-auto-dismiss class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium flex items-center justify-between shadow-sm">
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#071530] text-slate-300 border-t-4 border-yellow-500 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <x-pmii-logo class="h-12 w-12" />
                        <div>
                            <h3 class="text-white font-bold text-lg">{{ $orgSetting->nama_organisasi ?? 'PC PMII Wonosobo' }}</h3>
                            <p class="text-xs text-yellow-400 font-medium">Periode {{ $orgSetting->periode_aktif ?? '2025-2026' }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-300/90 leading-relaxed max-w-xl">
                        {{ $orgSetting->deskripsi_singkat ?? 'Pergerakan Mahasiswa Islam Indonesia Cabang Wonosobo.' }}
                    </p>
                </div>

                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4 text-yellow-400">Navigasi Publik</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-yellow-400 transition">Beranda</a></li>
                        <li><a href="{{ route('profil') }}" class="hover:text-yellow-400 transition">Profil Organisasi</a></li>
                        <li><a href="{{ route('struktur') }}" class="hover:text-yellow-400 transition">Struktur Kepengurusan</a></li>
                        <li><a href="{{ route('berita.index') }}" class="hover:text-yellow-400 transition">Berita & Kegiatan</a></li>
                        <li><a href="{{ route('agenda.index') }}" class="hover:text-yellow-400 transition">Agenda Event</a></li>
                        <li><a href="{{ route('kontak') }}" class="hover:text-yellow-400 transition">Kontak Sekretariat</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4 text-yellow-400">Sekretariat</h4>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        @if (!empty($orgSetting->alamat))
                            <li class="leading-relaxed">{{ $orgSetting->alamat }}</li>
                        @endif
                        @if (!empty($orgSetting->email))
                            <li>Email: <a href="mailto:{{ $orgSetting->email }}" class="text-yellow-300 hover:underline">{{ $orgSetting->email }}</a></li>
                        @endif
                        @if (!empty($orgSetting->telepon))
                            <li>Telp: {{ $orgSetting->telepon }}</li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} {{ $orgSetting->nama_organisasi ?? 'PC PMII Wonosobo' }}. Sistem Informasi Manajemen Organisasi & Kesekretariatan.</p>
                <p class="text-yellow-400/90 font-medium">Tangan Terkepal dan Maju ke Muka!</p>
            </div>
        </div>
    </footer>
</body>
</html>
