<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan {{ $periodeLabel }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10pt; color: #111827; margin: 20px 28px; }
        .kop { border-bottom: 3px double #0A1D42; padding-bottom: 8px; margin-bottom: 14px; text-align: center; }
        .kop-title { font-size: 13pt; font-weight: bold; color: #0A1D42; text-transform: uppercase; }
        .kop-sub { font-size: 9pt; color: #4b5563; margin-top: 2px; }
        h2 { font-size: 11.5pt; color: #0A1D42; margin: 10px 0 4px; text-align: center; text-transform: uppercase; }
        .periode { text-align: center; font-size: 9.5pt; color: #4b5563; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; font-size: 9pt; }
        th { background-color: #0A1D42; color: #ffffff; text-align: left; }
        .right { text-align: right; }
        .summary { margin-top: 14px; width: 55%; margin-left: auto; }
        .summary td { font-weight: bold; }
    </style>
</head>
<body>
    @php
        $logoFile = ($setting && $setting->logo_path && file_exists(storage_path('app/public/' . $setting->logo_path)))
            ? storage_path('app/public/' . $setting->logo_path)
            : public_path('images/logo-pmii.png');
    @endphp
    <div class="kop">
        <table style="width: 100%; border: none; margin: 0;">
            <tr>
                <td style="width: 64px; border: none; padding: 0; text-align: left; vertical-align: middle;">
                    @if (file_exists($logoFile))
                        <img src="{{ $logoFile }}" alt="Logo PMII" style="width: 52px; height: auto;">
                    @endif
                </td>
                <td style="border: none; padding: 0; text-align: center; vertical-align: middle;">
                    <div class="kop-title">Pengurus Cabang PMII Kabupaten Wonosobo</div>
                    <div class="kop-sub">{{ $setting->alamat }} • {{ $setting->email }}</div>
                </td>
                <td style="width: 64px; border: none; padding: 0;"></td>
            </tr>
        </table>
    </div>

    <h2>Laporan Keuangan Buku Kas Organisasi</h2>
    <div class="periode">Periode: {{ $periodeLabel }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 78px;">Tanggal</th>
                <th style="width: 110px;">Kategori</th>
                <th>Keterangan</th>
                <th class="right" style="width: 95px;">Debit (Masuk)</th>
                <th class="right" style="width: 95px;">Kredit (Keluar)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $idx => $t)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $t->tanggal_transaksi->format('d/m/Y') }}</td>
                    <td>{{ $t->kategori }}</td>
                    <td>{{ $t->keterangan }}</td>
                    <td class="right">{{ $t->jenis_transaksi === 'pemasukan' ? 'Rp ' . number_format((float) $t->nominal, 0, ',', '.') : '-' }}</td>
                    <td class="right">{{ $t->jenis_transaksi === 'pengeluaran' ? 'Rp ' . number_format((float) $t->nominal, 0, ',', '.') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Total Pemasukan (Debit)</td>
            <td class="right">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Pengeluaran (Kredit)</td>
            <td class="right">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
        </tr>
        <tr style="background: #fef9c3;">
            <td>Saldo Periode</td>
            <td class="right">Rp {{ number_format($saldoPeriode, 0, ',', '.') }}</td>
        </tr>
    </table>
</body>
</html>
