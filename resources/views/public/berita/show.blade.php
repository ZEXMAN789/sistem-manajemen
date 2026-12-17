@extends('layouts.public')

@section('title', $article->judul . ' — ' . ($orgSetting->nama_organisasi ?? 'PC PMII Wonosobo'))

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0A1D42] hover:text-yellow-600 mb-6">
            &larr; Kembali ke Daftar Berita
        </a>

        <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @if ($article->gambar_path)
                <img src="{{ asset('storage/' . $article->gambar_path) }}" alt="{{ $article->judul }}" class="w-full max-h-[440px] object-cover">
            @endif

            <div class="p-6 sm:p-10">
                <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-slate-500 mb-3">
                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800">Berita Organisasi</span>
                    <span>{{ $article->tanggal_publikasi->translatedFormat('l, d F Y') }}</span>
                    @if ($article->author)
                        <span>• Redaksi {{ $article->author->name }}</span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-4xl font-extrabold text-[#0A1D42] leading-tight">
                    {{ $article->judul }}
                </h1>

                @if ($article->ringkasan)
                    <p class="mt-4 text-base sm:text-lg text-slate-600 font-medium leading-relaxed border-l-4 border-yellow-500 pl-4">
                        {{ $article->ringkasan }}
                    </p>
                @endif

                <div class="mt-8 text-slate-700 leading-relaxed space-y-4 whitespace-pre-line text-sm sm:text-base">
                    {{ $article->isi }}
                </div>
            </div>
        </article>

        @if ($relatedNews->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-xl font-bold text-[#0A1D42] mb-5">Berita Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach ($relatedNews as $rel)
                        <a href="{{ route('berita.show', $rel->slug) }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition block">
                            <div class="text-xs font-semibold text-yellow-600 mb-1.5">{{ $rel->tanggal_publikasi->translatedFormat('d M Y') }}</div>
                            <h3 class="font-bold text-[#0A1D42] text-sm leading-snug line-clamp-2">{{ $rel->judul }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
