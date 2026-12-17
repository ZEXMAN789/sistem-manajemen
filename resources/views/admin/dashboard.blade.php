@extends('layouts.admin')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Dashboard Administrator PC PMII Wonosobo')

@section('content')
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-[#0A1D42] via-[#102A63] to-[#15346E] text-white rounded-2xl p-6 shadow-md border-b-4 border-yellow-500 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-yellow-400">Sistem Informasi Manajemen & Kesekretariatan</span>
            <h2 class="text-xl sm:text-2xl font-extrabold mt-1">Selamat Datang, {{ auth()->user()->name }}</h2>
            <p class="text-sm text-slate-200 mt-1">Periode Khidmat {{ $setting->periode_aktif ?? '2025-2026' }} • Seluruh metrik di bawah dihitung langsung dari database.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.kaders.create') }}" class="px-4 py-2.5 rounded-xl bg-yellow-500 hover:bg-yellow-400 text-[#0A1D42] font-bold text-xs transition">+ Tambah Kader</a>
            <a href="{{ route('admin.letter-generator.create') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-xs transition">Buat Surat Resmi</a>
        </div>
    </div>

    <!-- 8 Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Kader Terdaftar</span>
                <span class="w-9 h-9 rounded-xl bg-blue-50 text-[#0A1D42] flex items-center justify-center font-bold text-sm">K</span>
            </div>
            <div class="text-3xl font-extrabold text-[#0A1D42] mt-3">{{ number_format($totalKader) }}</div>
            <a href="{{ route('admin.kaders.index') }}" class="inline-block mt-2 text-xs font-semibold text-blue-700 hover:underline">Kelola database kader &rarr;</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Surat Masuk & Keluar</span>
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-sm">S</span>
            </div>
            <div class="mt-3 flex items-baseline gap-4">
                <div>
                    <span class="text-2xl font-extrabold text-[#0A1D42]">{{ number_format($totalSuratMasuk) }}</span>
                    <span class="text-xs text-slate-500 ml-1">Masuk</span>
                </div>
                <span class="text-slate-300">|</span>
                <div>
                    <span class="text-2xl font-extrabold text-[#0A1D42]">{{ number_format($totalSuratKeluar) }}</span>
                    <span class="text-xs text-slate-500 ml-1">Keluar</span>
                </div>
            </div>
            <a href="{{ route('admin.letters.index') }}" class="inline-block mt-2 text-xs font-semibold text-blue-700 hover:underline">Buka e-arsip surat &rarr;</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pemasukan & Pengeluaran</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-sm">Rp</span>
            </div>
            <div class="mt-2.5 space-y-1 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Masuk:</span>
                    <span class="font-bold text-emerald-700">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Keluar:</span>
                    <span class="font-bold text-rose-600">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
                </div>
            </div>
            <a href="{{ route('admin.finances.index') }}" class="inline-block mt-2 text-xs font-semibold text-blue-700 hover:underline">Lihat buku kas &rarr;</a>
        </div>

        <div class="bg-[#0A1D42] text-white rounded-2xl p-5 shadow-sm border border-yellow-500/30">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-yellow-400">Saldo Organisasi</span>
                <span class="w-9 h-9 rounded-xl bg-yellow-500 text-[#0A1D42] flex items-center justify-center font-extrabold text-xs">KAS</span>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white mt-3">
                Rp {{ number_format($saldoOrganisasi, 0, ',', '.') }}
            </div>
            <p class="text-xs text-slate-300 mt-2">Pemasukan dikurangi pengeluaran</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Surat Masuk</span>
            <div class="text-2xl font-extrabold text-[#0A1D42] mt-2">{{ number_format($totalSuratMasuk) }}</div>
            <p class="text-xs text-slate-500 mt-1">Arsip surat masuk terdata</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Surat Keluar</span>
            <div class="text-2xl font-extrabold text-[#0A1D42] mt-2">{{ number_format($totalSuratKeluar) }}</div>
            <p class="text-xs text-slate-500 mt-1">Arsip surat keluar terdata</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah Berita</span>
            <div class="text-2xl font-extrabold text-[#0A1D42] mt-2">{{ number_format($totalBerita) }}</div>
            <a href="{{ route('admin.news.index') }}" class="inline-block mt-1 text-xs font-semibold text-blue-700 hover:underline">Kelola berita &rarr;</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah Event</span>
            <div class="text-2xl font-extrabold text-[#0A1D42] mt-2">{{ number_format($totalEvent) }}</div>
            <a href="{{ route('admin.events.index') }}" class="inline-block mt-1 text-xs font-semibold text-blue-700 hover:underline">Kelola agenda event &rarr;</a>
        </div>
    </div>

    <!-- Grafik Keuangan & Ringkasan Organisasi -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-lg text-[#0A1D42]">Grafik Keuangan (6 Bulan Terakhir)</h3>
                    <p class="text-xs text-slate-500">Perbandingan pemasukan dan pengeluaran kas organisasi</p>
                </div>
                <a href="{{ route('admin.finances.report') }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-[#0A1D42]">Laporan Kas</a>
            </div>
            <div class="h-72">
                <canvas id="dashboardFinanceChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-lg text-[#0A1D42] mb-1">Ringkasan Data Organisasi</h3>
                <p class="text-xs text-slate-500 mb-4">Distribusi jenjang kaderisasi & komisariat</p>

                <div class="space-y-2.5 mb-6">
                    @foreach (\App\Models\Kader::JENJANG_OPTIONS as $jenjang)
                        @php $count = $kaderPerJenjang[$jenjang] ?? 0; @endphp
                        <div class="flex items-center justify-between text-sm bg-slate-50 px-3.5 py-2 rounded-xl border border-slate-100">
                            <span class="font-medium text-slate-700">{{ $jenjang }}</span>
                            <span class="font-bold text-[#0A1D42]">{{ $count }} Kader</span>
                        </div>
                    @endforeach
                </div>

                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Sebaran Komisariat</h4>
                <div class="space-y-2">
                    @forelse ($kaderPerKomisariat as $row)
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-600 truncate pr-2">{{ $row->komisariat }}</span>
                            <span class="font-bold text-[#0A1D42]">{{ $row->total }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada data komisariat.</p>
                    @endforelse
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 flex justify-between text-xs text-slate-500">
                <span>Pengurus Aktif</span>
                <span class="font-bold text-[#0A1D42]">{{ $totalPengurus }} Orang</span>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru & Kegiatan Mendatang -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h3 class="font-bold text-lg text-[#0A1D42] mb-4">Aktivitas Terbaru</h3>
            <div class="divide-y divide-slate-100">
                @forelse ($recentActivities as $act)
                    <div class="py-3 flex items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-[#0A1D42] text-[11px] font-bold">{{ $act->modul }}</span>
                                <span class="text-xs text-slate-400">{{ $act->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-slate-700 mt-1">{{ $act->deskripsi }}</p>
                        </div>
                        <span class="text-xs text-slate-500 shrink-0">{{ $act->user?->name ?? 'Sistem' }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-4">Belum ada aktivitas tercatat.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-lg text-[#0A1D42]">Kegiatan Mendatang</h3>
                <a href="{{ route('admin.events.create') }}" class="text-xs font-semibold text-blue-700 hover:underline">+ Event</a>
            </div>
            <div class="space-y-3">
                @forelse ($upcomingEvents as $ev)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-yellow-100 text-yellow-800">{{ $ev->status }}</span>
                            <span class="text-xs font-medium text-slate-500">{{ $ev->tanggal_kegiatan->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <h4 class="font-bold text-sm text-[#0A1D42] mt-2">{{ $ev->nama_kegiatan }}</h4>
                        <p class="text-xs text-slate-600 mt-1">{{ $ev->lokasi }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Tidak ada agenda mendatang.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('dashboardFinanceChart');
        if (!ctx || typeof window.Chart === 'undefined') return;

        new window.Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    {
                        label: 'Pemasukan (Debit)',
                        data: @json($chartPemasukan),
                        backgroundColor: '#0A1D42',
                        borderRadius: 6,
                    },
                    {
                        label: 'Pengeluaran (Kredit)',
                        data: @json($chartPengeluaran),
                        backgroundColor: '#EAB308',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
