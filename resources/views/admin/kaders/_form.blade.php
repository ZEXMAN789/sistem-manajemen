@php
    $isEdit = isset($kader);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">NIM *</label>
        <input type="text" name="nim" value="{{ old('nim', $kader->nim ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0A1D42]">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $kader->nama_lengkap ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0A1D42]">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Kelamin *</label>
        <select name="jenis_kelamin" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            @foreach (['Laki-laki', 'Perempuan'] as $jk)
                <option value="{{ $jk }}" {{ old('jenis_kelamin', $kader->jenis_kelamin ?? '') === $jk ? 'selected' : '' }}>{{ $jk }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Tempat Lahir *</label>
        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $kader->tempat_lahir ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Lahir *</label>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', isset($kader) && $kader->tanggal_lahir ? $kader->tanggal_lahir->format('Y-m-d') : '') }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Telepon / WA *</label>
        <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $kader->nomor_telepon ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $kader->email ?? '') }}"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Asal Universitas / Kampus *</label>
        <input type="text" name="asal_universitas" value="{{ old('asal_universitas', $kader->asal_universitas ?? '') }}" required
               placeholder="Contoh: UNSIQ Jawa Tengah di Wonosobo"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Fakultas *</label>
        <input type="text" name="fakultas" value="{{ old('fakultas', $kader->fakultas ?? '') }}" required
               placeholder="Contoh: Fakultas Teknik dan Ilmu Komputer"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Komisariat *</label>
        <input type="text" name="komisariat" value="{{ old('komisariat', $kader->komisariat ?? '') }}" required
               placeholder="Contoh: Komisariat Al-Asy'ari"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Jenjang Kaderisasi Saat Ini *</label>
        <select name="jenjang_kaderisasi" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            @foreach (\App\Models\Kader::JENJANG_OPTIONS as $j)
                <option value="{{ $j }}" {{ old('jenjang_kaderisasi', $kader->jenjang_kaderisasi ?? 'MAPABA') === $j ? 'selected' : '' }}>{{ $j }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Tahun Masuk *</label>
        <input type="number" name="tahun_masuk" min="1990" max="2100" value="{{ old('tahun_masuk', $kader->tahun_masuk ?? date('Y')) }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Lengkap *</label>
        <textarea name="alamat" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('alamat', $kader->alamat ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Kader (Opsional, JPG/PNG maks 2MB)</label>
        <input type="file" name="foto" accept="image/*" class="text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-slate-100 file:text-slate-700 file:font-semibold">
        @if ($isEdit && $kader->foto_path)
            <p class="text-xs text-slate-500 mt-1">Foto saat ini tersimpan. Unggah baru jika ingin mengganti.</p>
        @endif
    </div>
</div>

<!-- Riwayat Kaderisasi (MAPABA, PKD, PKL) -->
<div class="mt-8 pt-6 border-t border-slate-200">
    <h3 class="text-base font-bold text-[#0A1D42] mb-1">Riwayat Kaderisasi Formal</h3>
    <p class="text-xs text-slate-500 mb-4">Lengkapi status dan rincian pelaksanaan kaderisasi MAPABA, PKD, dan PKL.</p>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        @foreach (\App\Models\KaderisasiHistory::JENJANG_LEVELS as $lvl)
            @php
                $hist = $isEdit ? $kader->historyFor($lvl) : null;
                $statusVal = old("histories.{$lvl}.status", $hist->status ?? 'Belum');
            @endphp
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-sm text-[#0A1D42]">{{ $lvl }}</span>
                    <select name="histories[{{ $lvl }}][status]" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold">
                        <option value="Belum" {{ $statusVal === 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Lulus" {{ $statusVal === 'Lulus' ? 'selected' : '' }}>Lulus</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tahun Pelaksanaan</label>
                    <input type="text" name="histories[{{ $lvl }}][tahun_pelaksanaan]"
                           value="{{ old("histories.{$lvl}.tahun_pelaksanaan", $hist->tahun_pelaksanaan ?? '') }}"
                           placeholder="Contoh: 2024"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Lokasi</label>
                    <input type="text" name="histories[{{ $lvl }}][lokasi_pelaksanaan]"
                           value="{{ old("histories.{$lvl}.lokasi_pelaksanaan", $hist->lokasi_pelaksanaan ?? '') }}"
                           placeholder="Lokasi pelaksanaan"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Penyelenggara</label>
                    <input type="text" name="histories[{{ $lvl }}][penyelenggara]"
                           value="{{ old("histories.{$lvl}.penyelenggara", $hist->penyelenggara ?? '') }}"
                           placeholder="Komisariat / PC / PKC"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nomor Sertifikat (Opsional)</label>
                    <input type="text" name="histories[{{ $lvl }}][nomor_sertifikat]"
                           value="{{ old("histories.{$lvl}.nomor_sertifikat", $hist->nomor_sertifikat ?? '') }}"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">
                </div>
            </div>
        @endforeach
    </div>
</div>
