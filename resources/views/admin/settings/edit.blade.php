@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('page_title', 'Pengaturan Website & Profil Organisasi')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm max-w-5xl">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-[#0A1D42]">Identitas, Profil, dan Kontak Organisasi</h2>
            <p class="text-xs text-slate-500">Perubahan di sini otomatis memperbarui halaman Beranda, Profil Organisasi, Kontak, dan Kop Surat Resmi.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Organisasi *</label>
                    <input type="text" name="nama_organisasi" value="{{ old('nama_organisasi', $setting->nama_organisasi) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Periode Aktif *</label>
                    <input type="text" name="periode_aktif" value="{{ old('periode_aktif', $setting->periode_aktif) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tagline / Semboyan</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Singkat Organisasi</label>
                    <textarea name="deskripsi_singkat" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('deskripsi_singkat', $setting->deskripsi_singkat) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Sejarah Singkat PMII & PC PMII Wonosobo</label>
                    <textarea name="sejarah" rows="5" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('sejarah', $setting->sejarah) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Visi Organisasi</label>
                    <textarea name="visi" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('visi', $setting->visi) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Misi Organisasi</label>
                    <textarea name="misi" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('misi', $setting->misi) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tujuan Organisasi</label>
                    <textarea name="tujuan_organisasi" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('tujuan_organisasi', $setting->tujuan_organisasi) }}</textarea>
                </div>
            </div>

            <div class="pt-5 border-t border-slate-200 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <h3 class="font-bold text-base text-[#0A1D42]">Kontak, Media Sosial & Penandatangan Default</h3>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Sekretariat</label>
                    <textarea name="alamat" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('alamat', $setting->alamat) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email Resmi</label>
                    <input type="email" name="email" value="{{ old('email', $setting->email) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $setting->telepon) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp (Contoh: 6281234567890)</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">URL Website</label>
                    <input type="text" name="website" value="{{ old('website', $setting->website) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">URL Instagram</label>
                    <input type="text" name="instagram" value="{{ old('instagram', $setting->instagram) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">URL Facebook</label>
                    <input type="text" name="facebook" value="{{ old('facebook', $setting->facebook) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">URL YouTube</label>
                    <input type="text" name="youtube" value="{{ old('youtube', $setting->youtube) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">URL TikTok</label>
                    <input type="text" name="tiktok" value="{{ old('tiktok', $setting->tiktok) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Ketua (Penandatangan Surat)</label>
                    <input type="text" name="ketua_nama" value="{{ old('ketua_nama', $setting->ketua_nama) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jabatan Ketua</label>
                    <input type="text" name="ketua_jabatan" value="{{ old('ketua_jabatan', $setting->ketua_jabatan) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Sekretaris (Penandatangan Surat)</label>
                    <input type="text" name="sekretaris_nama" value="{{ old('sekretaris_nama', $setting->sekretaris_nama) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jabatan Sekretaris</label>
                    <input type="text" name="sekretaris_jabatan" value="{{ old('sekretaris_jabatan', $setting->sekretaris_jabatan) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Logo Organisasi (Opsional, PNG/JPG/SVG maks 2MB)</label>
                    <input type="file" name="logo" accept="image/*" class="text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-slate-100 file:font-semibold">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-sm font-bold shadow-sm cursor-pointer">
                    Simpan Pengaturan Website
                </button>
            </div>
        </form>
    </div>
@endsection
