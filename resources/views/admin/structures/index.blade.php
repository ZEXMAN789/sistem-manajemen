@extends('layouts.admin')

@section('title', 'Struktur Organisasi')
@section('page_title', 'Pengelolaan Struktur Kepengurusan')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-bold text-[#0A1D42]">Susunan Pengurus PC PMII Wonosobo</h2>
                <p class="text-xs text-slate-500">Atur pengurus, jabatan, bidang, urutan tampil, dan periode kepengurusan untuk halaman publik.</p>
            </div>
            <a href="{{ route('admin.structures.create') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-sm font-semibold shadow-sm">
                + Tambah Pengurus
            </a>
        </div>

        <form method="GET" action="{{ route('admin.structures.index') }}" class="flex flex-wrap gap-3 mb-6">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, jabatan, bidang..."
                   class="w-full sm:w-64 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select name="periode" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="">Semua Periode</option>
                @foreach ($periodes as $p)
                    <option value="{{ $p }}" {{ $periode === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-yellow-500 text-[#0A1D42] font-bold text-sm cursor-pointer">Filter</button>
            <a href="{{ route('admin.structures.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 text-sm">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-600">
                        <th class="px-4 py-3">Urutan</th>
                        <th class="px-4 py-3">Pengurus</th>
                        <th class="px-4 py-3">Jabatan & Bidang</th>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($structures as $item)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 font-mono font-bold text-[#0A1D42]">#{{ $item->urutan }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($item->foto_path)
                                        <img src="{{ asset('storage/' . $item->foto_path) }}" alt="{{ $item->nama_pengurus }}" class="w-10 h-10 rounded-full object-cover border border-yellow-400">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-[#0A1D42] text-yellow-400 font-bold text-xs flex items-center justify-center">
                                            {{ collect(explode(' ', $item->nama_pengurus))->take(2)->map(fn($w) => Str::upper(Str::substr($w, 0, 1)))->implode('') }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-[#0A1D42]">{{ $item->nama_pengurus }}</div>
                                        @if ($item->kader)
                                            <div class="text-xs text-slate-500">NIM: {{ $item->kader->nim }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $item->jabatan }}</div>
                                <div class="text-xs text-slate-500">{{ $item->bidang }}</div>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $item->periode }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $item->is_active ? 'Tampil Publik' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('admin.structures.edit', $item) }}" class="inline-block px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.structures.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus pengurus {{ $item->nama_pengurus }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada data struktur pengurus.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $structures->links() }}</div>
    </div>
@endsection
