@extends('layouts.admin')

@section('title', 'Detail Profil Kader')
@section('page_title', 'Detail Profil Kader')

@section('content')
    <div class="max-w-5xl space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.kaders.index') }}" class="text-sm font-semibold text-[#0A1D42] hover:text-yellow-600">&larr; Kembali ke Database Kader</a>
            <div class="flex gap-2">
                <a href="{{ route('admin.kaders.edit', $kader) }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-[#0A1D42] font-bold text-xs">Edit Profil</a>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center gap-6 pb-6 border-b border-slate-200">
                @if ($kader->foto_path)
                    <img src="{{ asset('storage/' . $kader->foto_path) }}" alt="{{ $kader->nama_lengkap }}" class="w-24 h-24 rounded-2xl object-cover border-2 border-yellow-400">
                @else
                    <div class="w-24 h-24 rounded-2xl bg-[#0A1D42] text-yellow-400 font-extrabold text-2xl flex items-center justify-center border-2 border-yellow-400">
                        {{ collect(explode(' ', $kader->nama_lengkap))->take(2)->map(fn($w) => Str::upper(Str::substr($w, 0, 1)))->implode('') }}
                    </div>
                @endif

                <div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#0A1D42]">{{ $kader->jenjang_kaderisasi }}</span>
                    <h2 class="text-2xl font-extrabold text-[#0A1D42] mt-2">{{ $kader->nama_lengkap }}</h2>
                    <p class="text-sm text-slate-600">NIM: <span class="font-mono font-semibold">{{ $kader->nim }}</span> • {{ $kader->komisariat }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 text-sm">
                <div class="space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Identitas Pribadi</h3>
                    <div><span class="text-slate-500">Jenis Kelamin:</span> <span class="font-semibold text-slate-800">{{ $kader->jenis_kelamin }}</span></div>
                    <div><span class="text-slate-500">Tempat, Tanggal Lahir:</span> <span class="font-semibold text-slate-800">{{ $kader->tempat_lahir }}, {{ $kader->tanggal_lahir->translatedFormat('d F Y') }}</span></div>
                    <div><span class="text-slate-500">Nomor Telepon:</span> <span class="font-semibold text-slate-800">{{ $kader->nomor_telepon }}</span></div>
                    <div><span class="text-slate-500">Email:</span> <span class="font-semibold text-slate-800">{{ $kader->email ?: '-' }}</span></div>
                    <div><span class="text-slate-500">Alamat:</span> <span class="font-semibold text-slate-800">{{ $kader->alamat }}</span></div>
                </div>

                <div class="space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Akademik & Keorganisasian</h3>
                    <div><span class="text-slate-500">Asal Universitas:</span> <span class="font-semibold text-slate-800">{{ $kader->asal_universitas }}</span></div>
                    <div><span class="text-slate-500">Fakultas:</span> <span class="font-semibold text-slate-800">{{ $kader->fakultas }}</span></div>
                    <div><span class="text-slate-500">Komisariat:</span> <span class="font-semibold text-slate-800">{{ $kader->komisariat }}</span></div>
                    <div><span class="text-slate-500">Tahun Masuk:</span> <span class="font-semibold text-slate-800">{{ $kader->tahun_masuk }}</span></div>
                    <div><span class="text-slate-500">Jenjang Kaderisasi:</span> <span class="font-semibold text-[#0A1D42]">{{ $kader->jenjang_kaderisasi }}</span></div>
                </div>
            </div>
        </div>

        <!-- Riwayat Kaderisasi -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <h3 class="text-lg font-bold text-[#0A1D42] mb-4">Riwayat Kaderisasi (MAPABA, PKD, PKL)</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach (\App\Models\KaderisasiHistory::JENJANG_LEVELS as $lvl)
                    @php $hist = $kader->historyFor($lvl); @endphp
                    <div class="rounded-xl border {{ ($hist && $hist->status === 'Lulus') ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-200 bg-slate-50' }} p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="font-extrabold text-[#0A1D42]">{{ $lvl }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ ($hist && $hist->status === 'Lulus') ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                {{ $hist->status ?? 'Belum' }}
                            </span>
                        </div>
                        <dl class="space-y-1.5 text-xs text-slate-600">
                            <div><span class="text-slate-400">Tahun:</span> <strong class="text-slate-800">{{ $hist->tahun_pelaksanaan ?: '-' }}</strong></div>
                            <div><span class="text-slate-400">Lokasi:</span> <strong class="text-slate-800">{{ $hist->lokasi_pelaksanaan ?: '-' }}</strong></div>
                            <div><span class="text-slate-400">Penyelenggara:</span> <strong class="text-slate-800">{{ $hist->penyelenggara ?: '-' }}</strong></div>
                            <div><span class="text-slate-400">No. Sertifikat:</span> <strong class="text-slate-800">{{ $hist->nomor_sertifikat ?: '-' }}</strong></div>
                        </dl>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
