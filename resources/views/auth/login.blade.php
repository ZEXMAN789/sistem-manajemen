<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Administrator — {{ $orgSetting->nama_organisasi ?? 'PC PMII Wonosobo' }}</title>
    <link rel="icon" type="image/png" href="{{ $orgSetting && $orgSetting->logo_path ? asset('storage/' . $orgSetting->logo_path) : asset('images/logo-pmii.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#071530] via-[#0A1D42] to-[#15346E] flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-md animate-fade-up">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-3 group">
                <x-pmii-logo class="h-16 w-16 transition-transform duration-300 group-hover:scale-105" />
                <div>
                    <h1 class="text-xl font-bold text-white tracking-tight">{{ $orgSetting->nama_organisasi ?? 'PC PMII Wonosobo' }}</h1>
                    <p class="text-xs text-yellow-400 font-medium uppercase tracking-wider mt-0.5">Sistem Informasi Manajemen & Kesekretariatan</p>
                </div>
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl border border-white/10 overflow-hidden">
            <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-500 to-amber-500"></div>
            <div class="p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-[#0A1D42]">Login Administrator</h2>
                    <p class="text-sm text-slate-500 mt-1">Masuk menggunakan akun pengurus harian (Ketua, Sekretaris, atau Bendahara).</p>
                </div>

                @if (session('error'))
                    <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="login" class="block text-sm font-semibold text-slate-700 mb-1.5">Username atau Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
                                   placeholder="admin atau admin@pmiiwonosobo.or.id"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0A1D42] focus:border-[#0A1D42]">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <input id="password" name="password" type="password" required
                                   placeholder="Masukkan password"
                                   class="w-full pl-10 pr-11 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0A1D42] focus:border-[#0A1D42]">
                            <button type="button" onclick="const p=document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 text-xs font-medium">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#0A1D42] focus:ring-[#0A1D42]">
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white font-semibold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer">
                        <span>Masuk ke Dashboard</span>
                        <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[#0A1D42] font-semibold hover:text-yellow-600 transition">
                        &larr; Kembali ke Beranda Publik
                    </a>
                    <span>Akses Terproteksi</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
