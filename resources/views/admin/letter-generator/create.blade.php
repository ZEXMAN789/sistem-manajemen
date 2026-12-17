@extends('layouts.admin')

@section('title', 'Buat Surat Otomatis')
@section('page_title', 'Generator Surat Resmi PMII')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <!-- Form Pengisian -->
        <div class="xl:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#0A1D42] mb-1">Formulir Pembuatan Surat</h2>
            <p class="text-xs text-slate-500 mb-5">Isi data surat di bawah; preview surat resmi PMII di sebelah kanan akan diperbarui secara otomatis.</p>

            <form method="POST" action="{{ route('admin.letter-generator.store') }}" id="generator-form" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Template Surat *</label>
                        <select name="jenis_template" id="jenis_template" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                            @foreach (\App\Models\GeneratedLetter::TEMPLATES as $key => $label)
                                <option value="{{ $key }}" {{ old('jenis_template', $template) === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Surat *</label>
                        <input type="text" name="nomor_surat" id="f_nomor" value="{{ old('nomor_surat', $nextNumber) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lampiran *</label>
                        <input type="text" name="lampiran" id="f_lampiran" value="{{ old('lampiran', '-') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Surat *</label>
                        <input type="date" name="tanggal_surat" id="f_tanggal" value="{{ old('tanggal_surat', date('Y-m-d')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tempat Penetapan *</label>
                        <input type="text" name="tempat_surat" id="f_tempat" value="{{ old('tempat_surat', 'Wonosobo') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Perihal *</label>
                        <input type="text" name="perihal" id="f_perihal" value="{{ old('perihal', '') }}" required placeholder="Contoh: Undangan Rapat Kerja Cabang" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tujuan Surat (Kepada Yth.) *</label>
                        <input type="text" name="tujuan_surat" id="f_tujuan" value="{{ old('tujuan_surat', '') }}" required placeholder="Ketua Komisariat / Pihak Terkait" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Tujuan</label>
                        <input type="text" name="alamat_tujuan" id="f_alamat" value="{{ old('alamat_tujuan', 'Di Tempat') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi Pokok Surat *</label>
                    <textarea name="isi_surat" id="f_isi" rows="5" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('isi_surat', "Assalamu'alaikum Warahmatullahi Wabarakatuh.\nSalam silaturahim teriring do'a kami sampaikan semoga sahabat senantiasa dalam lindungan Allah SWT serta sukses dalam menjalankan aktivitas sehari-hari.\n\nMelalui surat ini kami sampaikan maksud dan agenda kegiatan Pengurus Cabang PMII Wonosobo sebagai berikut:") }}</textarea>
                </div>

                <!-- Detail Tambahan Acara / Mandat -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="text-xs font-bold uppercase text-[#0A1D42]">Rincian Agenda / Mandat (Opsional)</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="detail_tambahan[hari_tanggal]" id="f_det_hari" value="{{ old('detail_tambahan.hari_tanggal') }}" placeholder="Hari / Tanggal Pelaksanaan" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        <input type="text" name="detail_tambahan[waktu]" id="f_det_waktu" value="{{ old('detail_tambahan.waktu') }}" placeholder="Waktu (Contoh: 09.00 WIB - Selesai)" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        <input type="text" name="detail_tambahan[tempat]" id="f_det_tempat" value="{{ old('detail_tambahan.tempat') }}" placeholder="Tempat / Lokasi" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        <input type="text" name="detail_tambahan[agenda]" id="f_det_agenda" value="{{ old('detail_tambahan.agenda') }}" placeholder="Agenda / Nama Penerima Mandat" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penandatangan 1 *</label>
                        <input type="text" name="nama_penandatangan_1" id="f_ttd1_nama" value="{{ old('nama_penandatangan_1', $setting->ketua_nama ?: 'Ahmad Fauzi, S.Pd.') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan Penandatangan 1 *</label>
                        <input type="text" name="jabatan_penandatangan_1" id="f_ttd1_jab" value="{{ old('jabatan_penandatangan_1', $setting->ketua_jabatan ?: 'Ketua Umum') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penandatangan 2</label>
                        <input type="text" name="nama_penandatangan_2" id="f_ttd2_nama" value="{{ old('nama_penandatangan_2', $setting->sekretaris_nama ?: 'Siti Rahmawati, S.H.') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan Penandatangan 2</label>
                        <input type="text" name="jabatan_penandatangan_2" id="f_ttd2_jab" value="{{ old('jabatan_penandatangan_2', $setting->sekretaris_jabatan ?: 'Sekretaris Umum') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 pt-1 cursor-pointer">
                    <input type="checkbox" name="simpan_ke_arsip" value="1" checked class="rounded border-slate-300 text-[#0A1D42]">
                    <span>Otomatis arsipkan PDF ke modul E-Arsip Surat Keluar</span>
                </label>

                <div class="pt-3 flex justify-end gap-3">
                    <a href="{{ route('admin.letter-generator.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold">Kembali</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0A1D42] hover:bg-[#15346E] text-white text-sm font-bold cursor-pointer">Simpan & Generate PDF</button>
                </div>
            </form>
        </div>

        <!-- Live Preview Surat Resmi PMII -->
        <div class="xl:col-span-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm text-slate-900" id="live-preview-box">
                <div class="text-xs font-bold uppercase tracking-wider text-yellow-600 mb-3">Live Preview Surat Resmi</div>

                <div class="border border-slate-300 p-6 sm:p-8 bg-white font-serif text-[13px] leading-relaxed">
                    <!-- Kop Surat -->
                    <div class="flex items-center gap-4 pb-3 border-b-4 border-double border-[#0A1D42]">
                        <x-pmii-logo :setting="$setting" class="h-14 w-14 shrink-0" />
                        <div class="text-center flex-1">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-[#0A1D42]">Pengurus Cabang</div>
                            <div class="text-base font-extrabold uppercase text-[#0A1D42]">Pergerakan Mahasiswa Islam Indonesia</div>
                            <div class="text-sm font-bold uppercase text-[#0A1D42]">(PMII) Kabupaten Wonosobo</div>
                            <div class="text-[10px] font-sans text-slate-600 mt-0.5">{{ $setting->alamat }} • Email: {{ $setting->email }}</div>
                        </div>
                    </div>

                    <div class="flex justify-between items-start mt-4 font-sans text-xs">
                        <table>
                            <tr><td class="pr-2">Nomor</td><td>: <span id="pv_nomor">{{ $nextNumber }}</span></td></tr>
                            <tr><td class="pr-2">Lamp.</td><td>: <span id="pv_lampiran">-</span></td></tr>
                            <tr><td class="pr-2">Hal</td><td>: <strong id="pv_perihal">-</strong></td></tr>
                        </table>
                        <div><span id="pv_tempat">Wonosobo</span>, <span id="pv_tanggal">{{ date('d-m-Y') }}</span></div>
                    </div>

                    <div class="mt-4 font-sans text-xs">
                        <div>Kepada Yth.</div>
                        <div class="font-bold" id="pv_tujuan">-</div>
                        <div id="pv_alamat">Di Tempat</div>
                    </div>

                    <div class="mt-4 whitespace-pre-line text-justify font-sans text-xs" id="pv_isi"></div>

                    <div id="pv_detail_box" class="mt-3 pl-4 font-sans text-xs space-y-1 hidden">
                        <div id="pv_row_hari"></div>
                        <div id="pv_row_waktu"></div>
                        <div id="pv_row_tempat"></div>
                        <div id="pv_row_agenda"></div>
                    </div>

                    <div class="mt-4 font-sans text-xs">
                        Demikian surat ini kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.
                        <div class="italic font-semibold mt-1">Wallahul Muwaffiq Ila Aqwamit Tharieq.</div>
                        <div class="italic font-semibold">Wassalamu'alaikum Warahmatullahi Wabarakatuh.</div>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-6 text-center font-sans text-xs">
                        <div>
                            <div id="pv_ttd1_jab" class="font-semibold">Ketua Umum</div>
                            <div class="h-14"></div>
                            <div id="pv_ttd1_nama" class="font-bold underline">{{ $setting->ketua_nama ?: 'Ahmad Fauzi, S.Pd.' }}</div>
                        </div>
                        <div>
                            <div id="pv_ttd2_jab" class="font-semibold">Sekretaris Umum</div>
                            <div class="h-14"></div>
                            <div id="pv_ttd2_nama" class="font-bold underline">{{ $setting->sekretaris_nama ?: 'Siti Rahmawati, S.H.' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const bind = (inputId, previewId, fallback = '-') => {
            const inp = document.getElementById(inputId);
            const pv = document.getElementById(previewId);
            if (!inp || !pv) return;
            const update = () => { pv.textContent = inp.value || fallback; };
            inp.addEventListener('input', update);
            update();
        };

        bind('f_nomor', 'pv_nomor');
        bind('f_lampiran', 'pv_lampiran');
        bind('f_perihal', 'pv_perihal', '(Perihal Surat)');
        bind('f_tempat', 'pv_tempat', 'Wonosobo');
        bind('f_tanggal', 'pv_tanggal');
        bind('f_tujuan', 'pv_tujuan', '(Tujuan Surat)');
        bind('f_alamat', 'pv_alamat', 'Di Tempat');
        bind('f_isi', 'pv_isi', '');
        bind('f_ttd1_nama', 'pv_ttd1_nama');
        bind('f_ttd1_jab', 'pv_ttd1_jab');
        bind('f_ttd2_nama', 'pv_ttd2_nama');
        bind('f_ttd2_jab', 'pv_ttd2_jab');

        const updateDetails = () => {
            const hari = document.getElementById('f_det_hari').value;
            const waktu = document.getElementById('f_det_waktu').value;
            const tempat = document.getElementById('f_det_tempat').value;
            const agenda = document.getElementById('f_det_agenda').value;
            const box = document.getElementById('pv_detail_box');
            const any = hari || waktu || tempat || agenda;
            box.classList.toggle('hidden', !any);
            document.getElementById('pv_row_hari').textContent = hari ? 'Hari/Tanggal : ' + hari : '';
            document.getElementById('pv_row_waktu').textContent = waktu ? 'Waktu        : ' + waktu : '';
            document.getElementById('pv_row_tempat').textContent = tempat ? 'Tempat       : ' + tempat : '';
            document.getElementById('pv_row_agenda').textContent = agenda ? 'Keterangan   : ' + agenda : '';
        };

        ['f_det_hari', 'f_det_waktu', 'f_det_tempat', 'f_det_agenda'].forEach((id) => {
            document.getElementById(id)?.addEventListener('input', updateDetails);
        });
        updateDetails();

        const tplSelect = document.getElementById('jenis_template');
        const defaultTemplates = {
            undangan: "Assalamu'alaikum Warahmatullahi Wabarakatuh.\nSalam silaturahim teriring do'a kami sampaikan semoga sahabat senantiasa dalam lindungan Allah SWT.\n\nSehubungan dengan akan dilaksanakannya agenda kegiatan Pengurus Cabang PMII Wonosobo, maka kami bermaksud mengundang sahabat untuk menghadiri kegiatan tersebut pada:",
            permohonan: "Assalamu'alaikum Warahmatullahi Wabarakatuh.\nSalam silaturahim teriring do'a kami sampaikan semoga Bapak/Ibu/Sahabat senantiasa diberikan kelancaran dalam beraktivitas.\n\nSehubungan dengan agenda kegiatan Pengurus Cabang PMII Wonosobo, bersama ini kami mengajukan permohonan dukungan/fasilitas kegiatan yang akan dilaksanakan pada:",
            mandat: "Assalamu'alaikum Warahmatullahi Wabarakatuh.\nPengurus Cabang Pergerakan Mahasiswa Islam Indonesia (PMII) Kabupaten Wonosobo dengan ini memberikan mandat penuh kepada kader/pengurus yang tersebut di bawah ini untuk mewakili organisasi dalam kegiatan:",
            pemberitahuan: "Assalamu'alaikum Warahmatullahi Wabarakatuh.\nDengan hormat, bersama surat ini Pengurus Cabang PMII Kabupaten Wonosobo menyampaikan pemberitahuan resmi terkait pelaksanaan agenda organisasi dengan rincian sebagai berikut:"
        };

        tplSelect?.addEventListener('change', () => {
            const isiEl = document.getElementById('f_isi');
            if (isiEl && defaultTemplates[tplSelect.value]) {
                isiEl.value = defaultTemplates[tplSelect.value];
                isiEl.dispatchEvent(new Event('input'));
            }
        });
    });
</script>
@endpush
