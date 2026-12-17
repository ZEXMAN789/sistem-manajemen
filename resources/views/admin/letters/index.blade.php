@extends('layouts.admin')

@section('title', 'Kesekretariatan & E-Arsip')
@section('page_title', 'Kesekretariatan & E-Arsip Surat')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase text-slate-500">Arsip Surat Masuk</div>
                <div class="text-2xl font-extrabold text-[#0A1D42] mt-1">{{ $totalMasuk }}</div>
            </div>
            <a href="{{ route('admin.letters.create', ['jenis' => 'masuk']) }}"
               class="px-4 py-2 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-xs font-bold transition">+ Surat Masuk</a>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase text-slate-500">Arsip Surat Keluar</div>
                <div class="text-2xl font-extrabold text-[#0A1D42] mt-1">{{ $totalKeluar }}</div>
            </div>
            <a href="{{ route('admin.letters.create', ['jenis' => 'keluar']) }}"
               class="px-4 py-2 rounded-xl bg-yellow-500 hover:bg-yellow-400 text-[#0A1D42] text-xs font-bold transition">+ Surat Keluar</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.letters.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nomor, perihal, asal/tujuan..."
                   class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select name="jenis_surat" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="">Semua Jenis Surat</option>
                <option value="masuk" {{ $jenis === 'masuk' ? 'selected' : '' }}>Surat Masuk</option>
                <option value="keluar" {{ $jenis === 'keluar' ? 'selected' : '' }}>Surat Keluar</option>
            </select>
            <input type="date" name="tanggal_dari" value="{{ $tanggalDari }}" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm" title="Dari tanggal">
            <input type="date" name="tanggal_sampai" value="{{ $tanggalSampai }}" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm" title="Sampai tanggal">
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#0A1D42] text-white font-bold text-sm cursor-pointer">Cari</button>
                <a href="{{ route('admin.letters.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-600 text-sm">Reset</a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-600">
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Nomor & Tanggal</th>
                        <th class="px-4 py-3">Perihal</th>
                        <th class="px-4 py-3">Asal / Tujuan</th>
                        <th class="px-4 py-3">Dokumen PDF</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($letters as $letter)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $letter->jenis_surat === 'masuk' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-900' }}">
                                    {{ $letter->jenis_surat === 'masuk' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-mono text-xs font-bold text-[#0A1D42]">{{ $letter->nomor_surat }}</div>
                                <div class="text-xs text-slate-500">{{ $letter->tanggal_surat->translatedFormat('d M Y') }} • {{ $letter->kategori_surat }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $letter->perihal }}</div>
                                @if ($letter->ringkasan)
                                    <div class="text-xs text-slate-500 line-clamp-1">{{ $letter->ringkasan }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $letter->asal_tujuan }}</td>
                            <td class="px-4 py-3">
                                @if ($letter->file_path)
                                    <a href="{{ route('admin.letters.download', $letter) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold">
                                        Unduh PDF
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">Tidak ada file</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('admin.letters.edit', $letter) }}" class="inline-block px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.letters.destroy', $letter) }}" class="inline" onsubmit="return confirm('Hapus arsip surat {{ $letter->nomor_surat }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada arsip surat yang tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $letters->links() }}</div>
    </div>
@endsection
