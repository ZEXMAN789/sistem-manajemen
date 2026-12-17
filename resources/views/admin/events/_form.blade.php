@php
    $isEdit = isset($event);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Kegiatan / Event *</label>
        <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan', $event->nama_kegiatan ?? '') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal & Waktu Mulai *</label>
        <input type="datetime-local" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', isset($event) ? $event->tanggal_kegiatan->format('Y-m-d\TH:i') : date('Y-m-d\T08:00')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal & Waktu Selesai (Opsional)</label>
        <input type="datetime-local" name="tanggal_selesai" value="{{ old('tanggal_selesai', isset($event) && $event->tanggal_selesai ? $event->tanggal_selesai->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Lokasi Kegiatan *</label>
        <input type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi ?? '') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Status Kegiatan *</label>
        <select name="status" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            @foreach (\App\Models\Event::STATUS_LIST as $st)
                <option value="{{ $st }}" {{ old('status', $event->status ?? 'Akan Datang') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Kegiatan *</label>
        <textarea name="deskripsi" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('deskripsi', $event->deskripsi ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Banner / Gambar Kegiatan (Opsional, JPG/PNG maks 3MB)</label>
        <input type="file" name="gambar" accept="image/*" class="text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-slate-100 file:font-semibold">
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_published" value="1" {{ old('is_published', $event->is_published ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-[#0A1D42]">
            <span>Publikasikan event di halaman publik</span>
        </label>
    </div>
</div>
