@extends('layouts.public')

@section('title', 'Profil Organisasi — ' . ($setting->nama_organisasi ?? 'PC PMII Wonosobo'))

@section('content')
    <section class="bg-[#0A1D42] text-white py-14 border-b-4 border-yellow-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-yellow-400">Profil Organisasi</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">{{ $setting->nama_organisasi ?? 'PC PMII Wonosobo' }}</h1>
            <p class="text-slate-300 mt-2 max-w-3xl text-sm sm:text-base">{{ $setting->tagline }}</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
        <!-- Info Card & Sejarah -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <h2 class="text-2xl font-bold text-[#0A1D42] mb-4 flex items-center gap-2.5">
                    <span class="w-2 h-7 rounded-full bg-yellow-500"></span>
                    Sejarah Singkat PMII & PC PMII Wonosobo
                </h2>
                <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed whitespace-pre-line text-sm sm:text-base">
                    {{ $setting->sejarah }}
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="bg-[#0A1D42] text-white rounded-2xl p-6 shadow-md">
                    <div class="flex items-center gap-3 mb-4">
                        <x-pmii-logo :setting="$setting" class="h-12 w-12" />
                        <div>
                            <div class="font-bold text-base">{{ $setting->nama_organisasi }}</div>
                            <div class="text-xs text-yellow-400">Periode {{ $setting->periode_aktif }}</div>
                        </div>
                    </div>
                    <dl class="space-y-3 text-sm border-t border-white/15 pt-4">
                        <div>
                            <dt class="text-xs text-slate-400">Ketua Umum</dt>
                            <dd class="font-semibold text-white">{{ $setting->ketua_nama ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-400">Sekretaris Umum</dt>
                            <dd class="font-semibold text-white">{{ $setting->sekretaris_nama ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-400">Alamat Sekretariat</dt>
                            <dd class="text-slate-200 leading-relaxed">{{ $setting->alamat ?: '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Visi & Misi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="inline-flex px-3 py-1 rounded-full bg-blue-50 text-[#0A1D42] text-xs font-bold uppercase tracking-wider mb-3">Visi Organisasi</div>
                <p class="text-slate-700 leading-relaxed text-base font-medium">{{ $setting->visi }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="inline-flex px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs font-bold uppercase tracking-wider mb-3">Misi Organisasi</div>
                <div class="text-slate-700 leading-relaxed text-sm sm:text-base whitespace-pre-line">{{ $setting->misi }}</div>
            </div>
        </div>

        <!-- Tujuan Organisasi -->
        <div class="bg-gradient-to-r from-[#0A1D42] to-[#15346E] text-white rounded-2xl p-6 sm:p-8 shadow-md">
            <span class="text-xs font-bold uppercase tracking-wider text-yellow-400">AD/ART Pasal 4</span>
            <h2 class="text-xl sm:text-2xl font-bold mt-1 mb-3">Tujuan Organisasi PMII</h2>
            <p class="text-slate-100 leading-relaxed text-sm sm:text-base">{{ $setting->tujuan_organisasi }}</p>
        </div>
    </section>
@endsection
