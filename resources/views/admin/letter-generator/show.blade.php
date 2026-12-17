@extends('layouts.admin')

@section('title', 'Preview Surat Resmi')
@section('page_title', 'Preview & Cetak Surat Resmi')

@section('content')
    <div class="no-print flex flex-wrap items-center justify-between gap-3 max-w-4xl mx-auto">
        <a href="{{ route('admin.letter-generator.index') }}" class="text-sm font-semibold text-[#0A1D42] hover:text-yellow-600">&larr; Kembali ke Generator Surat</a>
        <div class="flex gap-2.5">
            <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-bold cursor-pointer">
                Cetak Surat (Print)
            </button>
            <a href="{{ route('admin.letter-generator.pdf', $letter) }}" class="px-5 py-2 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-xs font-bold shadow-sm">
                Download PDF
            </a>
        </div>
    </div>

    <div class="max-w-4xl mx-auto bg-white rounded-2xl border border-slate-200 p-8 sm:p-12 shadow-sm text-slate-900">
        <!-- Kop Surat Resmi -->
        <div class="flex items-center gap-5 pb-4 border-b-4 border-double border-[#0A1D42]">
            <x-pmii-logo :setting="$setting" class="h-20 w-20 shrink-0" />
            <div class="text-center flex-1">
                <div class="text-xs font-bold uppercase tracking-widest text-[#0A1D42]">Pengurus Cabang</div>
                <div class="text-xl font-extrabold uppercase text-[#0A1D42]">Pergerakan Mahasiswa Islam Indonesia</div>
                <div class="text-base font-bold uppercase text-[#0A1D42]">(PMII) Kabupaten Wonosobo</div>
                <div class="text-xs text-slate-600 mt-1">
                    Sekretariat: {{ $setting->alamat }}
                    @if ($setting->email) • Email: {{ $setting->email }} @endif
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:justify-between gap-3 mt-6 text-sm">
            <table>
                <tr><td class="pr-3 font-medium">Nomor</td><td>: {{ $letter->nomor_surat }}</td></tr>
                <tr><td class="pr-3 font-medium">Lampiran</td><td>: {{ $letter->lampiran }}</td></tr>
                <tr><td class="pr-3 font-medium">Perihal</td><td>: <strong>{{ $letter->perihal }}</strong></td></tr>
            </table>
            <div class="text-sm">{{ $letter->tempat_surat }}, {{ $letter->tanggal_surat->translatedFormat('d F Y') }}</div>
        </div>

        <div class="mt-6 text-sm">
            <div>Kepada Yth.</div>
            <div class="font-bold">{{ $letter->tujuan_surat }}</div>
            @if ($letter->alamat_tujuan)
                <div>{{ $letter->alamat_tujuan }}</div>
            @endif
        </div>

        <div class="mt-6 text-sm leading-relaxed whitespace-pre-line text-justify">{{ $letter->isi_surat }}</div>

        @php $details = array_filter($letter->detail_tambahan ?? []); @endphp
        @if (!empty($details))
            <table class="mt-4 ml-6 text-sm">
                @if (!empty($details['hari_tanggal']))<tr><td class="pr-4 py-0.5">Hari / Tanggal</td><td>: {{ $details['hari_tanggal'] }}</td></tr>@endif
                @if (!empty($details['waktu']))<tr><td class="pr-4 py-0.5">Waktu</td><td>: {{ $details['waktu'] }}</td></tr>@endif
                @if (!empty($details['tempat']))<tr><td class="pr-4 py-0.5">Tempat</td><td>: {{ $details['tempat'] }}</td></tr>@endif
                @if (!empty($details['agenda']))<tr><td class="pr-4 py-0.5">Keterangan</td><td>: {{ $details['agenda'] }}</td></tr>@endif
            </table>
        @endif

        <div class="mt-6 text-sm leading-relaxed">
            <p>Demikian {{ strtolower($letter->templateLabel()) }} ini kami sampaikan. Atas perhatian dan kerjasama sahabat/Bapak/Ibu kami ucapkan terima kasih.</p>
            <p class="mt-3 font-semibold italic">Wallahul Muwaffiq Ila Aqwamit Tharieq.</p>
            <p class="font-semibold italic">Wassalamu'alaikum Warahmatullahi Wabarakatuh.</p>
        </div>

        <div class="mt-12 grid grid-cols-2 gap-8 text-center text-sm">
            <div>
                <div class="font-semibold">{{ $letter->jabatan_penandatangan_1 }}</div>
                <div class="h-20"></div>
                <div class="font-bold underline">{{ $letter->nama_penandatangan_1 }}</div>
            </div>
            @if ($letter->nama_penandatangan_2)
                <div>
                    <div class="font-semibold">{{ $letter->jabatan_penandatangan_2 }}</div>
                    <div class="h-20"></div>
                    <div class="font-bold underline">{{ $letter->nama_penandatangan_2 }}</div>
                </div>
            @endif
        </div>
    </div>
@endsection
