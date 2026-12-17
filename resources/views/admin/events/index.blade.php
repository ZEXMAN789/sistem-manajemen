@extends('layouts.admin')

@section('title', 'Agenda & Event')
@section('page_title', 'Pengelolaan Agenda & Event Organisasi')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-bold text-[#0A1D42]">Daftar Event & Kegiatan</h2>
                <p class="text-xs text-slate-500">Event yang dipublikasikan akan tampil di halaman Beranda dan Agenda Event publik.</p>
            </div>
            <a href="{{ route('admin.events.create') }}"
               class="px-4 py-2.5 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-sm font-semibold shadow-sm">+ Tambah Event</a>
        </div>

        <form method="GET" action="{{ route('admin.events.index') }}" class="flex flex-wrap gap-3 mb-6">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama kegiatan atau lokasi..." class="w-full sm:w-64 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select name="status" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="">Semua Status</option>
                @foreach (\App\Models\Event::STATUS_LIST as $st)
                    <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-yellow-500 text-[#0A1D42] font-bold text-sm cursor-pointer">Filter</button>
            <a href="{{ route('admin.events.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 text-sm">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-600">
                        <th class="px-4 py-3">Kegiatan</th>
                        <th class="px-4 py-3">Tanggal & Lokasi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Publikasi</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($events as $ev)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3">
                                <div class="font-bold text-[#0A1D42]">{{ $ev->nama_kegiatan }}</div>
                                <div class="text-xs text-slate-500 line-clamp-1">{{ $ev->deskripsi }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-xs font-semibold text-slate-700">{{ $ev->tanggal_kegiatan->translatedFormat('d M Y • H:i') }} WIB</div>
                                <div class="text-xs text-slate-500">{{ $ev->lokasi }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#0A1D42]">{{ $ev->status }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $ev->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $ev->is_published ? 'Publik' : 'Tersembunyi' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('admin.events.edit', $ev) }}" class="inline-block px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.events.destroy', $ev) }}" class="inline" onsubmit="return confirm('Hapus agenda event ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 text-xs font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada agenda event tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $events->links() }}</div>
    </div>
@endsection
