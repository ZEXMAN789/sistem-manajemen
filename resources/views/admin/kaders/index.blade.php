@extends('layouts.admin')

@section('title', 'Database Kader')
@section('page_title', 'Database Kader PC PMII Wonosobo')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-bold text-[#0A1D42]">Daftar Kader Terdaftar</h2>
                <p class="text-xs text-slate-500">Kelola data identitas kader, asal komisariat, fakultas, dan riwayat kaderisasi (MAPABA, PKD, PKL).</p>
            </div>
            <a href="{{ route('admin.kaders.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-sm font-semibold transition shadow-sm">
                + Tambah Kader
            </a>
        </div>

        <!-- Search & Filter -->
        <form method="GET" action="{{ route('admin.kaders.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari NIM, nama, email, HP..."
                   class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0A1D42]">

            <select name="komisariat" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0A1D42]">
                <option value="">Semua Komisariat</option>
                @foreach ($komisariatList as $item)
                    <option value="{{ $item }}" {{ $komisariat === $item ? 'selected' : '' }}>{{ $item }}</option>
                @endforeach
            </select>

            <select name="fakultas" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0A1D42]">
                <option value="">Semua Fakultas</option>
                @foreach ($fakultasList as $item)
                    <option value="{{ $item }}" {{ $fakultas === $item ? 'selected' : '' }}>{{ $item }}</option>
                @endforeach
            </select>

            <select name="jenjang" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0A1D42]">
                <option value="">Semua Jenjang</option>
                @foreach (\App\Models\Kader::JENJANG_OPTIONS as $j)
                    <option value="{{ $j }}" {{ $jenjang === $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-yellow-500 hover:bg-yellow-400 text-[#0A1D42] font-bold text-sm transition cursor-pointer">Filter</button>
                <a href="{{ route('admin.kaders.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-medium">Reset</a>
            </div>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-600">
                        <th class="px-4 py-3">NIM</th>
                        <th class="px-4 py-3">Nama Lengkap</th>
                        <th class="px-4 py-3">Komisariat & Fakultas</th>
                        <th class="px-4 py-3">Jenjang</th>
                        <th class="px-4 py-3">Riwayat Kaderisasi</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($kaders as $kader)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700">{{ $kader->nim }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.kaders.show', $kader) }}" class="font-bold text-[#0A1D42] hover:text-blue-700">{{ $kader->nama_lengkap }}</a>
                                <div class="text-xs text-slate-500">{{ $kader->nomor_telepon }} • Angkatan {{ $kader->tahun_masuk }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-800">{{ $kader->komisariat }}</div>
                                <div class="text-xs text-slate-500">{{ $kader->fakultas }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#0A1D42]">{{ $kader->jenjang_kaderisasi }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach (['MAPABA', 'PKD', 'PKL'] as $lvl)
                                        @php $hist = $kader->historyFor($lvl); @endphp
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold {{ ($hist && $hist->status === 'Lulus') ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-400' }}">
                                            {{ $lvl }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('admin.kaders.show', $kader) }}" class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Detail</a>
                                <a href="{{ route('admin.kaders.edit', $kader) }}" class="inline-block px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.kaders.destroy', $kader) }}" class="inline" onsubmit="return confirm('Hapus data kader {{ $kader->nama_lengkap }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada data kader yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $kaders->links() }}</div>
    </div>
@endsection
