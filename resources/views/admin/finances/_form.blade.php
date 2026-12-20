@php
    $isEdit = isset($transaction);
    $requireBukti = ! $isEdit || empty($transaction->bukti_path);
    $isPengeluaranCreate = ! $isEdit && ($defaultJenis ?? 'pemasukan') === 'pengeluaran';
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Transaksi *</label>
        <input type="date" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', isset($transaction) ? $transaction->tanggal_transaksi->format('Y-m-d') : date('Y-m-d')) }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Transaksi *</label>
        <select name="jenis_transaksi" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            @unless ($isPengeluaranCreate)
                <option value="pemasukan" {{ old('jenis_transaksi', $transaction->jenis_transaksi ?? ($defaultJenis ?? 'pemasukan')) === 'pemasukan' ? 'selected' : '' }}>Pemasukan (Debit)</option>
            @endunless
            <option value="pengeluaran" {{ old('jenis_transaksi', $transaction->jenis_transaksi ?? ($defaultJenis ?? 'pemasukan')) === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran (Kredit)</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori *</label>
        <select name="kategori" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            @foreach (\App\Models\FinancialTransaction::KATEGORI_LIST as $kat)
                <option value="{{ $kat }}" {{ old('kategori', $transaction->kategori ?? '') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Nominal (Rp) *</label>
        <input type="number" name="nominal" step="0.01" min="1" value="{{ old('nominal', isset($transaction) ? (float) $transaction->nominal : '') }}" required
               placeholder="Contoh: 500000"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan Transaksi *</label>
        <input type="text" name="keterangan" value="{{ old('keterangan', $transaction->keterangan ?? '') }}" required
               placeholder="Contoh: Iuran Wajib Komisariat / Pengadaan ATK Kesekretariatan"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 mb-1">
            Bukti Transaksi {{ $requireBukti ? '* (Wajib, JPG/PNG/PDF maks 3MB)' : '(Opsional jika tidak diganti, JPG/PNG/PDF maks 3MB)' }}
        </label>
        <input type="file" name="bukti" accept="image/*,application/pdf" {{ $requireBukti ? 'required' : '' }}
               class="text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-slate-100 file:font-semibold">
        @if ($isEdit && $transaction->bukti_path)
            <p class="text-xs text-slate-500 mt-1">
                Bukti tersimpan: <a href="{{ asset('storage/' . $transaction->bukti_path) }}" target="_blank" class="text-blue-600 underline">Lihat bukti saat ini</a>
            </p>
        @endif
    </div>
</div>
