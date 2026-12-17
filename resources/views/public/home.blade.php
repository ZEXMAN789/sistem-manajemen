@extends('layouts.public')

@section('title', 'Beranda — ' . ($setting->nama_organisasi ?? 'PC PMII Wonosobo'))

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#071530] via-[#0A1D42] to-[#15346E] text-white">
        <div class="absolute inset-0 opacity-15 pointer-events-none">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-yellow-400 blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-blue-400 blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6 animate-fade-up">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-yellow-500/15 border border-yellow-400/40 text-yellow-300 text-xs font-semibold tracking-wide uppercase">
                        <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                        Pengurus Cabang • Periode {{ $setting->periode_aktif ?? '2025-2026' }}
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                        {{ $setting->nama_organisasi ?? 'PC PMII Wonosobo' }}
                    </h1>
                    <p class="text-base sm:text-lg text-yellow-300 font-medium">
                        {{ $setting->tagline ?? 'Dzikir, Fikir, dan Amal Sholeh' }}
                    </p>
                    <p class="text-slate-200/95 text-sm sm:text-base leading-relaxed max-w-2xl">
                        {{ $setting->deskripsi_singkat }}
                    </p>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('profil') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-yellow-500 hover:bg-yellow-400 text-[#0A1D42] font-bold text-sm shadow-lg transition">
                            Profil Organisasi
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <a href="{{ route('agenda.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm transition">
                            Agenda & Event
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-6 sm:p-8 shadow-2xl">
                        <div class="flex items-center gap-4 pb-6 border-b border-white/15">
                            <x-pmii-logo :setting="$setting" class="h-16 w-16 shrink-0" />
                            <div>
                                <div class="text-xs uppercase tracking-wider text-yellow-300 font-semibold">Portal Resmi</div>
                                <div class="text-lg font-bold text-white">Manajemen & Informasi Publik</div>
                                <div class="text-xs text-slate-300 mt-0.5">Kabupaten Wonosobo, Jawa Tengah</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 pt-6">
                            <div class="bg-[#071530]/60 rounded-xl p-4 border border-white/10">
                                <div class="text-2xl font-extrabold text-yellow-400">{{ $stats['kader'] }}</div>
                                <div class="text-xs text-slate-300 mt-1">Kader Terdata</div>
                            </div>
                            <div class="bg-[#071530]/60 rounded-xl p-4 border border-white/10">
                                <div class="text-2xl font-extrabold text-yellow-400">{{ $stats['komisariat'] }}</div>
                                <div class="text-xs text-slate-300 mt-1">Komisariat Aktif</div>
                            </div>
                            <div class="bg-[#071530]/60 rounded-xl p-4 border border-white/10">
                                <div class="text-2xl font-extrabold text-white">{{ $stats['event'] }}</div>
                                <div class="text-xs text-slate-300 mt-1">Agenda Kegiatan</div>
                            </div>
                            <div class="bg-[#071530]/60 rounded-xl p-4 border border-white/10">
                                <div class="text-2xl font-extrabold text-white">{{ $stats['berita'] }}</div>
                                <div class="text-xs text-slate-300 mt-1">Berita Terbit</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Mendatang & Kegiatan Terbaru -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-yellow-600">Agenda Organisasi</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0A1D42] mt-1">Event Mendatang & Kegiatan Terbaru</h2>
            </div>
            <a href="{{ route('agenda.index') }}" class="text-sm font-semibold text-[#0A1D42] hover:text-yellow-600 transition">
                Lihat Semua Agenda &rarr;
            </a>
        </div>

        @php
            $displayEvents = $upcomingEvents->isNotEmpty() ? $upcomingEvents : $recentEvents->take(3);
        @endphp

        @if ($displayEvents->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                Belum ada agenda event yang dipublikasikan.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($displayEvents as $event)
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                        @if ($event->gambar_path)
                            <img src="{{ asset('storage/' . $event->gambar_path) }}" alt="{{ $event->nama_kegiatan }}" class="h-44 w-full object-cover">
                        @else
                            <div class="h-36 bg-gradient-to-r from-[#0A1D42] to-[#15346E] p-5 flex flex-col justify-between text-white">
                                <span class="inline-flex self-start px-2.5 py-1 rounded-full text-[11px] font-semibold bg-yellow-500 text-[#0A1D42]">
                                    {{ $event->status }}
                                </span>
                                <div class="text-xs text-yellow-300 font-medium">
                                    {{ $event->tanggal_kegiatan->translatedFormat('l, d F Y • H:i') }} WIB
                                </div>
                            </div>
                        @endif

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                @if ($event->gambar_path)
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                            {{ $event->status }}
                                        </span>
                                        <span class="text-xs text-slate-500">{{ $event->tanggal_kegiatan->translatedFormat('d M Y') }}</span>
                                    </div>
                                @endif
                                <h3 class="font-bold text-lg text-[#0A1D42] leading-snug">{{ $event->nama_kegiatan }}</h3>
                                <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ Str::limit(strip_tags($event->deskripsi), 120) }}</p>
                            </div>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-2 text-xs text-slate-500">
                                <svg class="w-4 h-4 text-yellow-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span class="truncate">{{ $event->lokasi }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Berita Terbaru -->
    <section class="bg-white border-y border-slate-200 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-yellow-600">Kabar Pergerakan</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0A1D42] mt-1">Berita & Informasi Terbaru</h2>
                </div>
                <a href="{{ route('berita.index') }}" class="text-sm font-semibold text-[#0A1D42] hover:text-yellow-600 transition">
                    Semua Berita &rarr;
                </a>
            </div>

            @if ($latestNews->isEmpty())
                <div class="rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                    Belum ada berita organisasi yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($latestNews as $item)
                        <article class="group bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden hover:shadow-md transition flex flex-col">
                            @if ($item->gambar_path)
                                <img src="{{ asset('storage/' . $item->gambar_path) }}" alt="{{ $item->judul }}" class="h-48 w-full object-cover group-hover:scale-[1.02] transition duration-300">
                            @else
                                <div class="h-40 bg-gradient-to-br from-[#0A1D42] to-[#1e40af] flex items-center justify-center p-6">
                                    <x-pmii-logo class="h-14 w-14 opacity-90" />
                                </div>
                            @endif

                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="text-xs font-semibold text-yellow-600 mb-2">
                                        {{ $item->tanggal_publikasi->translatedFormat('d F Y') }}
                                    </div>
                                    <h3 class="font-bold text-lg text-[#0A1D42] leading-snug group-hover:text-blue-800 transition">
                                        <a href="{{ route('berita.show', $item->slug) }}">{{ $item->judul }}</a>
                                    </h3>
                                    <p class="text-sm text-slate-600 mt-2.5 line-clamp-3">
                                        {{ $item->ringkasan ?: Str::limit(strip_tags($item->isi), 125) }}
                                    </p>
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-200/80">
                                    <a href="{{ route('berita.show', $item->slug) }}" class="text-xs font-bold text-[#0A1D42] hover:text-yellow-600 inline-flex items-center gap-1">
                                        Baca Selengkapnya &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Sekilas Pengurus Harian -->
    @if ($featuredStructures->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-yellow-600">Kepengurusan Aktif</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0A1D42] mt-1">Struktur PC PMII Wonosobo</h2>
                </div>
                <a href="{{ route('struktur') }}" class="text-sm font-semibold text-[#0A1D42] hover:text-yellow-600 transition">
                    Lihat Struktur Lengkap &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($featuredStructures as $person)
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center shadow-sm hover:shadow-md transition">
                        @if ($person->foto_path)
                            <img src="{{ asset('storage/' . $person->foto_path) }}" alt="{{ $person->nama_pengurus }}" class="w-20 h-20 rounded-full object-cover mx-auto border-2 border-yellow-400">
                        @else
                            <div class="w-20 h-20 rounded-full bg-[#0A1D42] text-yellow-400 font-bold text-xl flex items-center justify-center mx-auto border-2 border-yellow-400">
                                {{ collect(explode(' ', $person->nama_pengurus))->take(2)->map(fn($w) => Str::upper(Str::substr($w, 0, 1)))->implode('') }}
                            </div>
                        @endif
                        <h3 class="mt-4 font-bold text-[#0A1D42] text-base">{{ $person->nama_pengurus }}</h3>
                        <p class="text-xs font-semibold text-yellow-600 mt-1">{{ $person->jabatan }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $person->bidang }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
