@extends('layouts.public')

@section('title', 'Kontak Sekretariat — ' . ($setting->nama_organisasi ?? 'PC PMII Wonosobo'))

@section('content')
    <section class="bg-[#0A1D42] text-white py-14 border-b-4 border-yellow-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-yellow-400">Hubungi Kami</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Kontak & Sekretariat</h1>
            <p class="text-slate-300 mt-2 text-sm sm:text-base">Informasi alamat sekretariat, saluran komunikasi resmi, dan media sosial {{ $setting->nama_organisasi }}.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-[#0A1D42] text-yellow-400 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h2 class="font-bold text-lg text-[#0A1D42]">Alamat Sekretariat</h2>
                <p class="text-slate-600 text-sm leading-relaxed mt-2">
                    {{ $setting->alamat ?: 'Alamat belum diatur.' }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-[#0A1D42] text-yellow-400 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h2 class="font-bold text-lg text-[#0A1D42]">Email & Telepon</h2>
                <div class="text-sm text-slate-600 space-y-2 mt-2">
                    <p>Email: <a href="mailto:{{ $setting->email }}" class="font-semibold text-[#0A1D42] hover:text-yellow-600">{{ $setting->email ?: '-' }}</a></p>
                    <p>Telepon: <span class="font-semibold text-[#0A1D42]">{{ $setting->telepon ?: '-' }}</span></p>
                    @if ($setting->whatsapp)
                        <p>WhatsApp: <a href="https://wa.me/{{ preg_replace('/\D+/', '', $setting->whatsapp) }}" target="_blank" rel="noopener" class="font-semibold text-emerald-700 hover:underline">+{{ preg_replace('/\D+/', '', $setting->whatsapp) }}</a></p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-[#0A1D42] text-yellow-400 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                </div>
                <h2 class="font-bold text-lg text-[#0A1D42]">Media Sosial Resmi</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    @if ($setting->instagram)
                        <li><a href="{{ $setting->instagram }}" target="_blank" rel="noopener" class="text-[#0A1D42] font-semibold hover:text-yellow-600">Instagram &rarr;</a></li>
                    @endif
                    @if ($setting->facebook)
                        <li><a href="{{ $setting->facebook }}" target="_blank" rel="noopener" class="text-[#0A1D42] font-semibold hover:text-yellow-600">Facebook &rarr;</a></li>
                    @endif
                    @if ($setting->youtube)
                        <li><a href="{{ $setting->youtube }}" target="_blank" rel="noopener" class="text-[#0A1D42] font-semibold hover:text-yellow-600">YouTube &rarr;</a></li>
                    @endif
                    @if ($setting->tiktok)
                        <li><a href="{{ $setting->tiktok }}" target="_blank" rel="noopener" class="text-[#0A1D42] font-semibold hover:text-yellow-600">TikTok &rarr;</a></li>
                    @endif
                    @if ($setting->website)
                        <li><a href="{{ $setting->website }}" target="_blank" rel="noopener" class="text-[#0A1D42] font-semibold hover:text-yellow-600">Website Resmi &rarr;</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </section>
@endsection
