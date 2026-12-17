<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $letter->nomor_surat }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11pt; color: #111827; line-height: 1.5; margin: 24px 32px; }
        .kop { border-bottom: 3px double #0A1D42; padding-bottom: 10px; margin-bottom: 16px; text-align: center; }
        .kop-top { font-size: 10pt; font-weight: bold; color: #0A1D42; text-transform: uppercase; letter-spacing: 1px; }
        .kop-main { font-size: 14pt; font-weight: bold; color: #0A1D42; text-transform: uppercase; }
        .kop-sub { font-size: 11pt; font-weight: bold; color: #0A1D42; text-transform: uppercase; }
        .kop-addr { font-size: 8.5pt; color: #4b5563; margin-top: 4px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 10.5pt; }
        .meta-table td { vertical-align: top; padding: 1px 0; }
        .tujuan { margin-top: 16px; font-size: 10.5pt; }
        .isi { margin-top: 16px; text-align: justify; white-space: pre-line; font-size: 10.5pt; }
        .detail { margin-top: 10px; margin-left: 24px; font-size: 10.5pt; }
        .detail td { padding: 2px 8px 2px 0; }
        .penutup { margin-top: 16px; font-size: 10.5pt; }
        .ttd-table { width: 100%; margin-top: 36px; text-align: center; font-size: 10.5pt; }
        .ttd-space { height: 64px; }
    </style>
</head>
<body>
    @php
        $logoFile = ($setting && $setting->logo_path && file_exists(storage_path('app/public/' . $setting->logo_path)))
            ? storage_path('app/public/' . $setting->logo_path)
            : public_path('images/logo-pmii.png');
    @endphp
    <div class="kop">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 72px; text-align: left; vertical-align: middle;">
                    @if (file_exists($logoFile))
                        <img src="{{ $logoFile }}" alt="Logo PMII" style="width: 62px; height: auto;">
                    @endif
                </td>
                <td style="text-align: center; vertical-align: middle;">
                    <div class="kop-top">Pengurus Cabang</div>
                    <div class="kop-main">Pergerakan Mahasiswa Islam Indonesia</div>
                    <div class="kop-sub">(PMII) Kabupaten Wonosobo</div>
                    <div class="kop-addr">Sekretariat: {{ $setting->alamat }} | Email: {{ $setting->email }}</div>
                </td>
                <td style="width: 72px;"></td>
            </tr>
        </table>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 65%;">
                <table>
                    <tr><td style="width: 75px;">Nomor</td><td>: {{ $letter->nomor_surat }}</td></tr>
                    <tr><td>Lampiran</td><td>: {{ $letter->lampiran }}</td></tr>
                    <tr><td>Perihal</td><td>: <strong>{{ $letter->perihal }}</strong></td></tr>
                </table>
            </td>
            <td style="text-align: right;">
                {{ $letter->tempat_surat }}, {{ $letter->tanggal_surat->translatedFormat('d F Y') }}
            </td>
        </tr>
    </table>

    <div class="tujuan">
        <div>Kepada Yth.</div>
        <div><strong>{{ $letter->tujuan_surat }}</strong></div>
        @if ($letter->alamat_tujuan)
            <div>{{ $letter->alamat_tujuan }}</div>
        @endif
    </div>

    <div class="isi">{{ $letter->isi_surat }}</div>

    @php $details = array_filter($letter->detail_tambahan ?? []); @endphp
    @if (!empty($details))
        <table class="detail">
            @if (!empty($details['hari_tanggal']))<tr><td>Hari / Tanggal</td><td>: {{ $details['hari_tanggal'] }}</td></tr>@endif
            @if (!empty($details['waktu']))<tr><td>Waktu</td><td>: {{ $details['waktu'] }}</td></tr>@endif
            @if (!empty($details['tempat']))<tr><td>Tempat</td><td>: {{ $details['tempat'] }}</td></tr>@endif
            @if (!empty($details['agenda']))<tr><td>Keterangan</td><td>: {{ $details['agenda'] }}</td></tr>@endif
        </table>
    @endif

    <div class="penutup">
        <p>Demikian {{ strtolower($letter->templateLabel()) }} ini kami sampaikan. Atas perhatian dan kerjasama sahabat/Bapak/Ibu kami ucapkan terima kasih.</p>
        <p><em><strong>Wallahul Muwaffiq Ila Aqwamit Tharieq.</strong></em><br>
        <em><strong>Wassalamu'alaikum Warahmatullahi Wabarakatuh.</strong></em></p>
    </div>

    <table class="ttd-table">
        <tr>
            <td style="width: 50%;">
                <div>{{ $letter->jabatan_penandatangan_1 }}</div>
                <div class="ttd-space"></div>
                <div><strong><u>{{ $letter->nama_penandatangan_1 }}</u></strong></div>
            </td>
            @if ($letter->nama_penandatangan_2)
                <td style="width: 50%;">
                    <div>{{ $letter->jabatan_penandatangan_2 }}</div>
                    <div class="ttd-space"></div>
                    <div><strong><u>{{ $letter->nama_penandatangan_2 }}</u></strong></div>
                </td>
            @endif
        </tr>
    </table>
</body>
</html>
