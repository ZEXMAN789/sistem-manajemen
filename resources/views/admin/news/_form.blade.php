@php
    $isEdit = isset($article);
@endphp

<div class="space-y-5">
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Berita *</label>
        <input type="text" name="judul" value="{{ old('judul', $article->judul ?? '') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Publikasi *</label>
            <input type="date" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', isset($article) ? $article->tanggal_publikasi->format('Y-m-d') : date('Y-m-d')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Status Publikasi *</label>
            <select name="status" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <option value="published" {{ old('status', $article->status ?? 'published') === 'published' ? 'selected' : '' }}>Published (Tampil di Publik)</option>
                <option value="draft" {{ old('status', $article->status ?? 'published') === 'draft' ? 'selected' : '' }}>Draft (Simpan Sementara)</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Ringkasan Berita (Opsional)</label>
        <textarea name="ringkasan" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('ringkasan', $article->ringkasan ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Isi Berita *</label>
        <textarea name="isi" rows="8" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('isi', $article->isi ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Gambar Berita (Opsional, JPG/PNG maks 3MB)</label>
        <input type="file" name="gambar" accept="image/*" class="text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-slate-100 file:font-semibold">
    </div>
</div>
