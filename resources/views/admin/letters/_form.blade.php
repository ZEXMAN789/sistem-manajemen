@php
    $isEdit = isset($letter);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Surat *</label>
        <select name="jenis_surat" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            <option value="masuk" {{ old('jenis_surat', $letter->jenis_surat ?? ($defaultJenis ?? 'masuk')) === 'masuk' ? 'selected' : '' }}>Surat Masuk</option>
            <option value="keluar" {{ old('jenis_surat', $letter->jenis_surat ?? ($defaultJenis ?? 'masuk')) === 'keluar' ? 'selected' : '' }}>Surat Keluar</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori Surat *</label>
        <select name="kategori_surat" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            @foreach (['Undangan', 'Permohonan', 'Mandat', 'Pemberitahuan', 'Edaran', 'Surat Keputusan', 'Umum'] as $kat)
                <option value="{{ $kat }}" {{ old('kategori_surat', $letter->kategori_surat ?? 'Umum') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Surat *</label>
        <input type="text" name="nomor_surat" value="{{ old('nomor_surat', $letter->nomor_surat ?? '') }}" required
               placeholder="Contoh: 045/PC-XIII/V-02/A-I/XII/2026"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Surat *</label>
        <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', isset($letter) ? $letter->tanggal_surat->format('Y-m-d') : date('Y-m-d')) }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Perihal *</label>
        <input type="text" name="perihal" value="{{ old('perihal', $letter->perihal ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Asal Surat (jika masuk) / Tujuan Surat (jika keluar) *</label>
        <input type="text" name="asal_tujuan" value="{{ old('asal_tujuan', $letter->asal_tujuan ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Ringkasan / Catatan Arsip</label>
        <textarea name="ringkasan" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('ringkasan', $letter->ringkasan ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Upload Dokumen PDF {{ $isEdit ? '(Opsional jika tidak diganti)' : '*' }} (Maks 5 MB)</label>
        <input type="file" name="dokumen" accept="application/pdf,.pdf" {{ $isEdit ? '' : 'required' }}
               class="text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-slate-100 file:font-semibold">
        @if ($isEdit && $letter->file_path)
            <p class="text-xs text-slate-500 mt-1">File tersimpan: {{ $letter->file_original_name ?? basename($letter->file_path) }}</p>
        @endif
    </div>
</div>
