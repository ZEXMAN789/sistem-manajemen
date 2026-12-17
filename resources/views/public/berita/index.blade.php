@extends('layouts.public')

@section('title', 'Berita & Kegiatan — ' . ($orgSetting->nama_organisasi ?? 'PC PMII Wonosobo'))

@section('content')
    <section class="bg-[#0A1D42] text-white py-14 border-b-4 border-yellow-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-yellow-400">Publikasi Organisasi</span>
                <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Berita & Kegiatan</h1>
                <p class="text-slate-300 mt-2 text-sm sm:text-base">Informasi aktual aktivitas kaderisasi, advokasi, dan pergerakan PC PMII Wonosobo.</p>
            </div>

            <form method="GET" action="{{ route('berita.index') }}" class="flex gap-2 w-full md:w-80">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari berita..."
                       class="flex-1 rounded-xl bg-white/10 border border-white/25 text-white placeholder-slate-300 text-sm px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-yellow-500 text-[#0A1D42] font-bold text-sm hover:bg-yellow-400 transition">
                    Cari
                </button>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($news->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500">
                Tidak ada berita yang ditemukan.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($news as $item)
                    <article class="group bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                        @if ($item->gambar_path)
                            <img src="{{ asset('storage/' . $item->gambar_path) }}" alt="{{ $item->judul }}" class="h-48 w-full object-cover">
                        @else
                            <div class="h-40 bg-gradient-to-br from-[#0A1D42] to-[#15346E] flex items-center justify-center">
                                <x-pmii-logo class="h-14 w-14" />
                            </div>
                        @endif

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="text-xs font-semibold text-yellow-600 mb-2">
                                    {{ $item->tanggal_publikasi->translatedFormat('d F Y') }}
                                </div>
                                <h2 class="font-bold text-lg text-[#0A1D42] leading-snug group-hover:text-blue-800 transition">
                                    <a href="{{ route('berita.show', $item->slug) }}">{{ $item->judul }}</a>
                                </h2>
                                <p class="text-sm text-slate-600 mt-2.5 line-clamp-3">
                                    {{ $item->ringkasan ?: Str::limit(strip_tags($item->isi), 140) }}
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100">
                                <a href="{{ route('berita.show', $item->slug) }}" class="text-xs font-bold text-[#0A1D42] hover:text-yellow-600">
                                    Baca Detail Berita &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $news->links() }}
            </div>
        @endif
    </section>
@endsection
