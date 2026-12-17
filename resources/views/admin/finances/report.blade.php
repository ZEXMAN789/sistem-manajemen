@extends('layouts.admin')

@section('title', 'Laporan Keuangan & Grafik Kas')
@section('page_title', 'Laporan Keuangan Bulanan & Tahunan')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-[#0A1D42]">Laporan Kas — {{ $periodeLabel }}</h2>
                <p class="text-xs text-slate-500">Pilih laporan kas bulanan atau tahunan dan cetak dalam format PDF.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.finances.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold">&larr; Buku Kas</a>
                <a href="{{ route('admin.finances.pdf', ['mode' => $mode, 'bulan' => $bulan, 'tahun' => $tahun]) }}"
                   class="px-4 py-2 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-xs font-bold shadow-sm">
                    Cetak / Unduh Laporan PDF
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.finances.report') }}" class="flex flex-wrap gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
            <select name="mode" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                <option value="bulanan" {{ $mode === 'bulanan' ? 'selected' : '' }}>Laporan Kas Bulanan</option>
                <option value="tahunan" {{ $mode === 'tahunan' ? 'selected' : '' }}>Laporan Kas Tahunan</option>
            </select>

            <select name="bulan" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ (int) $bulan === $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::createFromDate(2026, $m, 1)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>

            <input type="number" name="tahun" value="{{ $tahun }}" min="2000" max="2100" class="w-28 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
            <button type="submit" class="px-5 py-2 rounded-xl bg-yellow-500 text-[#0A1D42] font-bold text-sm cursor-pointer">Tampilkan Laporan</button>
        </form>

        <!-- Ringkasan Periode -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-4">
                <div class="text-xs font-bold uppercase text-emerald-700">Pemasukan ({{ $periodeLabel }})</div>
                <div class="text-xl font-extrabold text-emerald-800 mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-xl border border-rose-200 bg-rose-50/50 p-4">
                <div class="text-xs font-bold uppercase text-rose-700">Pengeluaran ({{ $periodeLabel }})</div>
                <div class="text-xl font-extrabold text-rose-800 mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-xl bg-[#0A1D42] text-white p-4">
                <div class="text-xs font-bold uppercase text-yellow-400">Surplus / Saldo ({{ $periodeLabel }})</div>
                <div class="text-xl font-extrabold mt-1">Rp {{ number_format($saldoPeriode, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Grafik Tahunan -->
        <div class="border border-slate-200 rounded-xl p-5">
            <h3 class="font-bold text-sm text-[#0A1D42] mb-3">Grafik Pemasukan vs Pengeluaran Tahun {{ $tahun }}</h3>
            <div class="h-64">
                <canvas id="financeReportChart"></canvas>
            </div>
        </div>

        <!-- Tabel Rincian -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-600">
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3 text-right">Debit (Masuk)</th>
                        <th class="px-4 py-3 text-right">Kredit (Keluar)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $idx => $t)
                        <tr>
                            <td class="px-4 py-2.5 text-slate-500">{{ $idx + 1 }}</td>
                            <td class="px-4 py-2.5">{{ $t->tanggal_transaksi->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-2.5">{{ $t->kategori }}</td>
                            <td class="px-4 py-2.5">{{ $t->keterangan }}</td>
                            <td class="px-4 py-2.5 text-right text-emerald-700 font-semibold">
                                {{ $t->jenis_transaksi === 'pemasukan' ? 'Rp ' . number_format((float) $t->nominal, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-4 py-2.5 text-right text-rose-600 font-semibold">
                                {{ $t->jenis_transaksi === 'pengeluaran' ? 'Rp ' . number_format((float) $t->nominal, 0, ',', '.') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada transaksi pada periode {{ $periodeLabel }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('financeReportChart');
        if (!ctx || typeof window.Chart === 'undefined') return;

        new window.Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    { label: 'Pemasukan', data: @json($chartPemasukan), backgroundColor: '#0A1D42', borderRadius: 5 },
                    { label: 'Pengeluaran', data: @json($chartPengeluaran), backgroundColor: '#EAB308', borderRadius: 5 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true } }
            }
        });
    });
</script>
@endpush
