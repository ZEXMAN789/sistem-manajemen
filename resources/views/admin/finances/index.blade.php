@extends('layouts.admin')

@section('title', 'Keuangan & Buku Kas')
@section('page_title', 'Pengelolaan Keuangan & Buku Kas')

@section('content')
    <!-- Rekapitulasi Saldo -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase text-slate-500">Total Pemasukan (Debit)</div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-2">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-bold uppercase text-slate-500">Total Pengeluaran (Kredit)</div>
            <div class="text-2xl font-extrabold text-rose-600 mt-2">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
        </div>
        <div class="bg-[#0A1D42] text-white rounded-2xl p-5 shadow-sm border border-yellow-500/30">
            <div class="text-xs font-bold uppercase text-yellow-400">Saldo Organisasi (Pemasukan - Pengeluaran)</div>
            <div class="text-2xl font-extrabold text-white mt-2">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-bold text-[#0A1D42]">Riwayat Transaksi Buku Kas</h2>
                <p class="text-xs text-slate-500">Catat pemasukan, pengeluaran, pantau saldo otomatis, serta cetak laporan kas bulanan/tahunan.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.finances.report') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-[#0A1D42] hover:bg-slate-50 text-xs font-bold">Laporan & Grafik Kas</a>
                <a href="{{ route('admin.finances.create', ['jenis' => 'pemasukan']) }}" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">+ Pemasukan</a>
                <a href="{{ route('admin.finances.create', ['jenis' => 'pengeluaran']) }}" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">+ Pengeluaran</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.finances.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari keterangan atau kategori..." class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select name="jenis_transaksi" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <option value="">Semua Jenis</option>
                <option value="pemasukan" {{ $jenis === 'pemasukan' ? 'selected' : '' }}>Pemasukan (Debit)</option>
                <option value="pengeluaran" {{ $jenis === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran (Kredit)</option>
            </select>
            <input type="date" name="tanggal_dari" value="{{ $tanggalDari }}" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <input type="date" name="tanggal_sampai" value="{{ $tanggalSampai }}" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#0A1D42] text-white text-sm font-bold cursor-pointer">Filter</button>
                <a href="{{ route('admin.finances.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-600 text-sm">Reset</a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-600">
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $trx)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3 text-slate-700 whitespace-nowrap">{{ $trx->tanggal_transaksi->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $trx->jenis_transaksi === 'pemasukan' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $trx->jenis_transaksi === 'pemasukan' ? 'Debit (Masuk)' : 'Kredit (Keluar)' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $trx->kategori }}</td>
                            <td class="px-4 py-3 text-slate-800">
                                {{ $trx->keterangan }}
                                @if ($trx->bukti_path)
                                    <a href="{{ asset('storage/' . $trx->bukti_path) }}" target="_blank" class="ml-1.5 text-xs text-blue-600 underline">[Bukti]</a>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-bold whitespace-nowrap {{ $trx->jenis_transaksi === 'pemasukan' ? 'text-emerald-700' : 'text-rose-600' }}">
                                {{ $trx->jenis_transaksi === 'pemasukan' ? '+' : '-' }} Rp {{ number_format((float) $trx->nominal, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('admin.finances.edit', $trx) }}" class="inline-block px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.finances.destroy', $trx) }}" class="inline" onsubmit="return confirm('Hapus transaksi kas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada transaksi keuangan tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $transactions->links() }}</div>
    </div>
@endsection
