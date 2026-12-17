@extends('layouts.public')

@section('title', 'Struktur Kepengurusan — ' . ($setting->nama_organisasi ?? 'PC PMII Wonosobo'))

@section('content')
    <section class="bg-[#0A1D42] text-white py-14 border-b-4 border-yellow-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-yellow-400">Susunan Pengurus Cabang</span>
                <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Struktur Kepengurusan</h1>
                <p class="text-slate-300 mt-2 text-sm sm:text-base">Periode Kepengurusan {{ $selectedPeriode }}</p>
            </div>

            @if ($periodes->count() > 1)
                <form method="GET" action="{{ route('struktur') }}" class="flex items-center gap-2">
                    <label for="periode" class="text-xs text-slate-300">Periode:</label>
                    <select id="periode" name="periode" onchange="this.form.submit()"
                            class="rounded-xl bg-white/10 border border-white/25 text-white text-sm px-3.5 py-2 focus:outline-none">
                        @foreach ($periodes as $p)
                            <option value="{{ $p }}" class="text-slate-900" {{ $selectedPeriode === $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($structures->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                Data struktur kepengurusan untuk periode {{ $selectedPeriode }} belum tersedia.
            </div>
        @else
            <div class="space-y-12">
                @foreach ($structures as $bidang => $members)
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-2 h-7 rounded-full bg-yellow-500"></span>
                            <h2 class="text-xl sm:text-2xl font-bold text-[#0A1D42]">{{ $bidang }}</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($members as $member)
                                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex items-center gap-4">
                                    @if ($member->foto_path)
                                        <img src="{{ asset('storage/' . $member->foto_path) }}" alt="{{ $member->nama_pengurus }}"
                                             class="w-16 h-16 rounded-full object-cover border-2 border-yellow-400 shrink-0">
                                    @else
                                        <div class="w-16 h-16 rounded-full bg-[#0A1D42] text-yellow-400 font-bold text-lg flex items-center justify-center border-2 border-yellow-400 shrink-0">
                                            {{ collect(explode(' ', $member->nama_pengurus))->take(2)->map(fn($w) => Str::upper(Str::substr($w, 0, 1)))->implode('') }}
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <h3 class="font-bold text-[#0A1D42] text-base truncate">{{ $member->nama_pengurus }}</h3>
                                        <p class="text-sm font-semibold text-yellow-600 mt-0.5">{{ $member->jabatan }}</p>
                                        <span class="inline-block mt-1.5 text-[11px] px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-medium">
                                            Periode {{ $member->periode }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
