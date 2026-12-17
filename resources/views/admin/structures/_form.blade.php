@php
    $isEdit = isset($structure);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Ambil dari Database Kader (Opsional)</label>
        <select name="kader_id" id="kader_select" onchange="if(this.value){ const txt = this.options[this.selectedIndex].dataset.nama; if(txt) document.getElementById('nama_pengurus_input').value = txt; }"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            <option value="">-- Input Manual / Tidak Terhubung Kader --</option>
            @foreach ($kaders as $k)
                <option value="{{ $k->id }}" data-nama="{{ $k->nama_lengkap }}" {{ (string) old('kader_id', $structure->kader_id ?? '') === (string) $k->id ? 'selected' : '' }}>
                    {{ $k->nama_lengkap }} ({{ $k->nim }})
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Pengurus *</label>
        <input id="nama_pengurus_input" type="text" name="nama_pengurus" value="{{ old('nama_pengurus', $structure->nama_pengurus ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Jabatan *</label>
        <input type="text" name="jabatan" value="{{ old('jabatan', $structure->jabatan ?? '') }}" required
               placeholder="Contoh: Ketua Umum, Sekretaris Umum, Ketua Biro..."
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Bidang / Departemen *</label>
        <input type="text" name="bidang" value="{{ old('bidang', $structure->bidang ?? 'Pengurus Harian') }}" required
               placeholder="Contoh: Pengurus Harian, Biro Kaderisasi, KOPRI"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Periode Kepengurusan *</label>
        <input type="text" name="periode" value="{{ old('periode', $structure->periode ?? ($orgSetting->periode_aktif ?? '2025-2026')) }}" required
               placeholder="Contoh: 2025-2026"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Urutan Tampil *</label>
        <input type="number" name="urutan" min="1" max="999" value="{{ old('urutan', $structure->urutan ?? 1) }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Pengurus (Opsional, JPG/PNG maks 2MB)</label>
        <input type="file" name="foto" accept="image/*" class="text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-slate-100 file:font-semibold">
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $structure->is_active ?? true) ? 'checked' : '' }}
                   class="rounded border-slate-300 text-[#0A1D42]">
            <span>Tampilkan pada halaman Struktur Kepengurusan publik</span>
        </label>
    </div>
</div>
