@extends('layouts.admin')

@section('title', 'Publikasi Berita')
@section('page_title', 'Pengelolaan Berita Organisasi')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-bold text-[#0A1D42]">Daftar Berita & Artikel</h2>
                <p class="text-xs text-slate-500">Berita dengan status Published akan langsung tampil pada halaman publik.</p>
            </div>
            <a href="{{ route('admin.news.create') }}"
               class="px-4 py-2.5 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-sm font-semibold shadow-sm">+ Tulis Berita</a>
        </div>

        <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-wrap gap-3 mb-6">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul berita..." class="w-full sm:w-64 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select name="status" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-yellow-500 text-[#0A1D42] font-bold text-sm cursor-pointer">Filter</button>
            <a href="{{ route('admin.news.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 text-sm">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-600">
                        <th class="px-4 py-3">Judul Berita</th>
                        <th class="px-4 py-3">Tanggal Publikasi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($news as $item)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($item->gambar_path)
                                        <img src="{{ asset('storage/' . $item->gambar_path) }}" alt="{{ $item->judul }}" class="w-14 h-10 rounded-lg object-cover shrink-0">
                                    @endif
                                    <div>
                                        <div class="font-bold text-[#0A1D42]">{{ $item->judul }}</div>
                                        <div class="text-xs text-slate-500 line-clamp-1">{{ $item->ringkasan ?: Str::limit(strip_tags($item->isi), 80) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $item->tanggal_publikasi->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                @if ($item->status === 'published')
                                    <a href="{{ route('berita.show', $item->slug) }}" target="_blank" class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">Lihat</a>
                                @endif
                                <a href="{{ route('admin.news.edit', $item) }}" class="inline-block px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.news.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 text-xs font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-slate-500">Belum ada berita tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $news->links() }}</div>
    </div>
@endsection
