@extends('layouts.admin')

@section('title', 'Generator Surat Otomatis')
@section('page_title', 'Generator Surat Resmi PMII')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-bold text-[#0A1D42]">Pilih Template Surat Resmi</h2>
                <p class="text-xs text-slate-500">Buat surat otomatis lengkap dengan kop resmi PC PMII Wonosobo, preview langsung, dan unduh PDF.</p>
            </div>
            <a href="{{ route('admin.letter-generator.create') }}"
               class="px-4 py-2.5 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-sm font-semibold shadow-sm">+ Buat Surat Baru</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            @foreach (\App\Models\GeneratedLetter::TEMPLATES as $key => $label)
                <a href="{{ route('admin.letter-generator.create', ['template' => $key]) }}"
                   class="p-4 rounded-xl border border-slate-200 bg-slate-50 hover:border-yellow-500 hover:bg-yellow-50/40 transition block">
                    <div class="text-xs font-bold uppercase text-yellow-700">Template Resmi</div>
                    <div class="font-bold text-[#0A1D42] mt-1">{{ $label }}</div>
                    <div class="text-xs text-slate-500 mt-1">Buat {{ strtolower($label) }} &rarr;</div>
                </a>
            @endforeach
        </div>

        <h3 class="font-bold text-base text-[#0A1D42] mb-3">Riwayat Surat yang Pernah Dibuat</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-600">
                        <th class="px-4 py-3">Template</th>
                        <th class="px-4 py-3">Nomor Surat</th>
                        <th class="px-4 py-3">Perihal & Tujuan</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($generatedLetters as $item)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#0A1D42]">{{ $item->templateLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-800">{{ $item->nomor_surat }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#0A1D42]">{{ $item->perihal }}</div>
                                <div class="text-xs text-slate-500">Kepada: {{ $item->tujuan_surat }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->tanggal_surat->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('admin.letter-generator.show', $item) }}" class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold">Preview</a>
                                <a href="{{ route('admin.letter-generator.pdf', $item) }}" class="inline-block px-2.5 py-1 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-xs font-semibold">Unduh PDF</a>
                                <form method="POST" action="{{ route('admin.letter-generator.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus riwayat surat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada surat yang dibuat melalui generator.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $generatedLetters->links() }}</div>
    </div>
@endsection
