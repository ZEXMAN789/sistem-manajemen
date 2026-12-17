@extends('layouts.public')

@section('title', 'Agenda Event — ' . ($orgSetting->nama_organisasi ?? 'PC PMII Wonosobo'))

@section('content')
    <section class="bg-[#0A1D42] text-white py-14 border-b-4 border-yellow-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-yellow-400">Kalender Pergerakan</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Agenda & Event Organisasi</h1>
            <p class="text-slate-300 mt-2 text-sm sm:text-base">Jadwal kaderisasi, diskusi publik, dan kegiatan resmi PC PMII Wonosobo.</p>

            <form method="GET" action="{{ route('agenda.index') }}" class="mt-6 flex flex-wrap gap-3">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama kegiatan atau lokasi..."
                       class="w-full sm:w-72 rounded-xl bg-white/10 border border-white/25 text-white placeholder-slate-300 text-sm px-4 py-2.5 focus:outline-none">
                <select name="status" class="rounded-xl bg-white/10 border border-white/25 text-white text-sm px-4 py-2.5 focus:outline-none">
                    <option value="" class="text-slate-900">Semua Status</option>
                    @foreach (\App\Models\Event::STATUS_LIST as $st)
                        <option value="{{ $st }}" class="text-slate-900" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-yellow-500 text-[#0A1D42] font-bold text-sm hover:bg-yellow-400 transition">
                    Filter Agenda
                </button>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($events->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500">
                Belum ada agenda event sesuai filter yang dipilih.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($events as $event)
                    @php
                        $badgeColor = match($event->status) {
                            'Akan Datang' => 'bg-blue-100 text-blue-800',
                            'Berlangsung' => 'bg-emerald-100 text-emerald-800',
                            'Selesai' => 'bg-slate-100 text-slate-700',
                            default => 'bg-rose-100 text-rose-800',
                        };
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                        @if ($event->gambar_path)
                            <img src="{{ asset('storage/' . $event->gambar_path) }}" alt="{{ $event->nama_kegiatan }}" class="h-44 w-full object-cover">
                        @endif

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                        {{ $event->status }}
                                    </span>
                                    <span class="text-xs font-semibold text-yellow-700">
                                        {{ $event->tanggal_kegiatan->translatedFormat('d M Y') }}
                                    </span>
                                </div>

                                <h2 class="font-bold text-lg text-[#0A1D42] leading-snug">{{ $event->nama_kegiatan }}</h2>
                                <p class="text-sm text-slate-600 mt-2.5 leading-relaxed">{{ $event->deskripsi }}</p>
                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-yellow-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ $event->tanggal_kegiatan->translatedFormat('l, d F Y • H:i') }} WIB</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-yellow-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>{{ $event->lokasi }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $events->links() }}
            </div>
        @endif
    </section>
@endsection
