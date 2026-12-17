<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\FinancialTransaction;
use App\Models\GeneratedLetter;
use App\Models\Kader;
use App\Models\KaderisasiHistory;
use App\Models\Letter;
use App\Models\ManagementStructure;
use App\Models\News;
use App\Models\OrganizationSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Administrator (Ketua, Sekretaris, Bendahara menggunakan satu role administrator)
        $ketua = User::updateOrCreate(
            ['email' => 'admin@pmiiwonosobo.or.id'],
            [
                'name' => 'Ahmad Fauzi, S.Pd.',
                'username' => 'admin',
                'role' => User::ROLE_ADMINISTRATOR,
                'jabatan_label' => 'Ketua PC PMII Wonosobo',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'sekretaris@pmiiwonosobo.or.id'],
            [
                'name' => 'Siti Rahmawati, S.H.',
                'username' => 'sekretaris',
                'role' => User::ROLE_ADMINISTRATOR,
                'jabatan_label' => 'Sekretaris PC PMII Wonosobo',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'bendahara@pmiiwonosobo.or.id'],
            [
                'name' => 'Muhammad Rizky Pratama, S.E.',
                'username' => 'bendahara',
                'role' => User::ROLE_ADMINISTRATOR,
                'jabatan_label' => 'Bendahara PC PMII Wonosobo',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Pengaturan Website & Profil Organisasi PC PMII Wonosobo
        OrganizationSetting::updateOrCreate(
            ['id' => 1],
            [
                'nama_organisasi' => 'PC PMII Wonosobo',
                'tagline' => 'Dzikir, Fikir, dan Amal Sholeh — Bergerak Progresif untuk Wonosobo Bermartabat',
                'deskripsi_singkat' => 'Pergerakan Mahasiswa Islam Indonesia (PMII) Cabang Wonosobo merupakan organisasi kemahasiswaan berbasis Ahlussunnah wal Jamaah an-Nahdliyah yang mewadahi kaderisasi intelektual, sosial, dan kepemimpinan mahasiswa di Kabupaten Wonosobo.',
                'sejarah' => "Pergerakan Mahasiswa Islam Indonesia (PMII) lahir pada 17 April 1960 di Surabaya sebagai wujud aspirasi mahasiswa Nahdliyin untuk berkontribusi dalam pembangunan bangsa melalui gerakan intelektual dan keislaman yang moderat.\n\nDi Kabupaten Wonosobo, Pengurus Cabang (PC) PMII Wonosobo tumbuh bersama perkembangan perguruan tinggi dan pesantren kampus di wilayah Wonosobo, khususnya Universitas Sains Al-Qur'an (UNSIQ) Jawa Tengah di Wonosobo serta perguruan tinggi mitra lainnya. PC PMII Wonosobo terus menggerakkan kaderisasi berjenjang (MAPABA, PKD, PKL), advokasi masyarakat, serta penguatan literasi dan kepemimpinan pemuda.",
                'visi' => 'Terwujudnya kader PMII Wonosobo yang bertaqwa, berilmu, kritis, progresif, dan berakhlakul karimah berbasis nilai-nilai Ahlussunnah wal Jamaah an-Nahdliyah untuk kemajuan umat dan bangsa.',
                'misi' => "1. Menyelenggarakan kaderisasi formal, informal, dan non-formal yang terstruktur, masif, dan berkualitas di seluruh komisariat dan rayon se-Wonosobo.\n2. Mengembangkan tradisi keilmuan, riset sosial, dan gerakan literasi mahasiswa yang solutif terhadap persoalan daerah.\n3. Menguatkan peran advokasi sosial, kerakyatan, serta pemberdayaan masyarakat di Kabupaten Wonosobo.\n4. Membangun tata kelola administrasi, kesekretariatan, dan keuangan organisasi yang modern, transparan, dan akuntabel.",
                'tujuan_organisasi' => 'Terbentuknya pribadi muslim Indonesia yang bertaqwa kepada Allah Subhanahu wa Ta\'ala, berbudi luhur, berilmu, cakap, dan bertanggung jawab dalam mengamalkan ilmunya serta komitmen memperjuangkan cita-cita kemerdekaan Indonesia.',
                'periode_aktif' => '2025-2026',
                'alamat' => 'Jl. KH. Abdurrahman Wahid Km. 03, Kalibeber, Mojotengah, Kabupaten Wonosobo, Jawa Tengah 56351',
                'email' => 'sekretariat@pmiiwonosobo.or.id',
                'telepon' => '(0286) 321456',
                'whatsapp' => '6281234567890',
                'instagram' => 'https://instagram.com/pcpmiiwonosobo',
                'facebook' => 'https://facebook.com/pcpmiiwonosobo',
                'youtube' => 'https://youtube.com/@pcpmiiwonosobo',
                'tiktok' => 'https://tiktok.com/@pcpmiiwonosobo',
                'website' => 'https://pmiiwonosobo.or.id',
                'ketua_nama' => 'Ahmad Fauzi, S.Pd.',
                'ketua_jabatan' => 'Ketua Umum PC PMII Wonosobo',
                'sekretaris_nama' => 'Siti Rahmawati, S.H.',
                'sekretaris_jabatan' => 'Sekretaris Umum PC PMII Wonosobo',
            ]
        );

        // 3. Data Kader & Riwayat Kaderisasi (MAPABA, PKD, PKL)
        $kaderList = [
            [
                'nim' => '2022150001',
                'nama_lengkap' => 'Ahmad Fauzi, S.Pd.',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Wonosobo',
                'tanggal_lahir' => '2001-04-12',
                'alamat' => 'Ds. Kalibeber, Kec. Mojotengah, Kab. Wonosobo',
                'nomor_telepon' => '081234560001',
                'email' => 'ahmad.fauzi@pmiiwonosobo.or.id',
                'asal_universitas' => 'UNSIQ Jawa Tengah di Wonosobo',
                'fakultas' => 'Fakultas Ilmu Tarbiyah dan Keguruan',
                'komisariat' => 'Komisariat Al-Asy\'ari',
                'jenjang_kaderisasi' => 'PKL',
                'tahun_masuk' => 2020,
                'histories' => [
                    ['jenjang' => 'MAPABA', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2020', 'lokasi_pelaksanaan' => 'Gedung NU Wonosobo', 'penyelenggara' => 'PR PMII Tarbiyah'],
                    ['jenjang' => 'PKD', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2022', 'lokasi_pelaksanaan' => 'PP Al-Asy\'ariyyah Kalibeber', 'penyelenggara' => 'PK PMII Al-Asy\'ari'],
                    ['jenjang' => 'PKL', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2024', 'lokasi_pelaksanaan' => 'Semarang', 'penyelenggara' => 'PKC PMII Jawa Tengah'],
                ],
            ],
            [
                'nim' => '2022150002',
                'nama_lengkap' => 'Siti Rahmawati, S.H.',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Wonosobo',
                'tanggal_lahir' => '2001-08-19',
                'alamat' => 'Kel. Jaraksari, Kec. Wonosobo, Kab. Wonosobo',
                'nomor_telepon' => '081234560002',
                'email' => 'siti.rahma@pmiiwonosobo.or.id',
                'asal_universitas' => 'UNSIQ Jawa Tengah di Wonosobo',
                'fakultas' => 'Fakultas Syariah dan Hukum',
                'komisariat' => 'Komisariat Al-Asy\'ari',
                'jenjang_kaderisasi' => 'PKL',
                'tahun_masuk' => 2020,
                'histories' => [
                    ['jenjang' => 'MAPABA', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2020', 'lokasi_pelaksanaan' => 'Aula UNSIQ Wonosobo', 'penyelenggara' => 'PR PMII Syariah'],
                    ['jenjang' => 'PKD', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2022', 'lokasi_pelaksanaan' => 'MWC NU Mojotengah', 'penyelenggara' => 'PK PMII Al-Asy\'ari'],
                    ['jenjang' => 'PKL', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2024', 'lokasi_pelaksanaan' => 'Magelang', 'penyelenggara' => 'PC PMII Magelang'],
                ],
            ],
            [
                'nim' => '2022150003',
                'nama_lengkap' => 'Muhammad Rizky Pratama, S.E.',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Banjarnegara',
                'tanggal_lahir' => '2002-01-25',
                'alamat' => 'Jl. Dieng Km. 02, Kec. Wonosobo, Kab. Wonosobo',
                'nomor_telepon' => '081234560003',
                'email' => 'rizky.pratama@pmiiwonosobo.or.id',
                'asal_universitas' => 'UNSIQ Jawa Tengah di Wonosobo',
                'fakultas' => 'Fakultas Ekonomi dan Bisnis',
                'komisariat' => 'Komisariat Al-Asy\'ari',
                'jenjang_kaderisasi' => 'PKD',
                'tahun_masuk' => 2021,
                'histories' => [
                    ['jenjang' => 'MAPABA', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2021', 'lokasi_pelaksanaan' => 'Kampus UNSIQ', 'penyelenggara' => 'PR PMII Ekonomi'],
                    ['jenjang' => 'PKD', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2023', 'lokasi_pelaksanaan' => 'Wisma PMII Wonosobo', 'penyelenggara' => 'PC PMII Wonosobo'],
                    ['jenjang' => 'PKL', 'status' => 'Belum', 'tahun_pelaksanaan' => null, 'lokasi_pelaksanaan' => null, 'penyelenggara' => null],
                ],
            ],
            [
                'nim' => '2023150014',
                'nama_lengkap' => 'Nayla Khusna Maulida',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Wonosobo',
                'tanggal_lahir' => '2003-05-09',
                'alamat' => 'Ds. Kertek, Kec. Kertek, Kab. Wonosobo',
                'nomor_telepon' => '085234560014',
                'email' => 'nayla.maulida@gmail.com',
                'asal_universitas' => 'UNSIQ Jawa Tengah di Wonosobo',
                'fakultas' => 'Fakultas Teknik dan Ilmu Komputer',
                'komisariat' => 'Komisariat Al-Asy\'ari',
                'jenjang_kaderisasi' => 'PKD',
                'tahun_masuk' => 2023,
                'histories' => [
                    ['jenjang' => 'MAPABA', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2023', 'lokasi_pelaksanaan' => 'Aula FASTIKOM UNSIQ', 'penyelenggara' => 'PR PMII Teknik'],
                    ['jenjang' => 'PKD', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2025', 'lokasi_pelaksanaan' => 'Gedung PCNU Wonosobo', 'penyelenggara' => 'PK PMII Al-Asy\'ari'],
                    ['jenjang' => 'PKL', 'status' => 'Belum', 'tahun_pelaksanaan' => null, 'lokasi_pelaksanaan' => null, 'penyelenggara' => null],
                ],
            ],
            [
                'nim' => '2024150028',
                'nama_lengkap' => 'Bagus Setiawan',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Temanggung',
                'tanggal_lahir' => '2004-11-03',
                'alamat' => 'Ds. Leksono, Kec. Leksono, Kab. Wonosobo',
                'nomor_telepon' => '085234560028',
                'email' => 'bagus.setiawan@gmail.com',
                'asal_universitas' => 'STIE Tambi Wonosobo',
                'fakultas' => 'Fakultas Ekonomi dan Bisnis',
                'komisariat' => 'Komisariat Dieng Raya',
                'jenjang_kaderisasi' => 'MAPABA',
                'tahun_masuk' => 2024,
                'histories' => [
                    ['jenjang' => 'MAPABA', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2024', 'lokasi_pelaksanaan' => 'Balai Desa Garung', 'penyelenggara' => 'PK PMII Dieng Raya'],
                    ['jenjang' => 'PKD', 'status' => 'Belum', 'tahun_pelaksanaan' => null, 'lokasi_pelaksanaan' => null, 'penyelenggara' => null],
                    ['jenjang' => 'PKL', 'status' => 'Belum', 'tahun_pelaksanaan' => null, 'lokasi_pelaksanaan' => null, 'penyelenggara' => null],
                ],
            ],
            [
                'nim' => '2025150041',
                'nama_lengkap' => 'Zahra Aulia Putri',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Wonosobo',
                'tanggal_lahir' => '2005-02-17',
                'alamat' => 'Ds. Selomerto, Kec. Selomerto, Kab. Wonosobo',
                'nomor_telepon' => '085234560041',
                'email' => 'zahra.aulia@gmail.com',
                'asal_universitas' => 'UNSIQ Jawa Tengah di Wonosobo',
                'fakultas' => 'Fakultas Ilmu Kesehatan',
                'komisariat' => 'Komisariat Nusantara',
                'jenjang_kaderisasi' => 'MAPABA',
                'tahun_masuk' => 2025,
                'histories' => [
                    ['jenjang' => 'MAPABA', 'status' => 'Lulus', 'tahun_pelaksanaan' => '2025', 'lokasi_pelaksanaan' => 'MWC NU Selomerto', 'penyelenggara' => 'PK PMII Nusantara'],
                    ['jenjang' => 'PKD', 'status' => 'Belum', 'tahun_pelaksanaan' => null, 'lokasi_pelaksanaan' => null, 'penyelenggara' => null],
                    ['jenjang' => 'PKL', 'status' => 'Belum', 'tahun_pelaksanaan' => null, 'lokasi_pelaksanaan' => null, 'penyelenggara' => null],
                ],
            ],
        ];

        $createdKaders = [];
        foreach ($kaderList as $item) {
            $histories = $item['histories'];
            unset($item['histories']);
            $item['created_by'] = $ketua->id;

            $kader = Kader::updateOrCreate(['nim' => $item['nim']], $item);
            $createdKaders[] = $kader;

            foreach ($histories as $history) {
                KaderisasiHistory::updateOrCreate(
                    ['kader_id' => $kader->id, 'jenjang' => $history['jenjang']],
                    $history
                );
            }
        }

        // 4. Struktur Kepengurusan PC PMII Wonosobo
        $structures = [
            ['nama_pengurus' => 'Ahmad Fauzi, S.Pd.', 'jabatan' => 'Ketua Umum', 'bidang' => 'Pengurus Harian', 'periode' => '2025-2026', 'urutan' => 1, 'kader_id' => $createdKaders[0]->id],
            ['nama_pengurus' => 'Siti Rahmawati, S.H.', 'jabatan' => 'Sekretaris Umum', 'bidang' => 'Pengurus Harian', 'periode' => '2025-2026', 'urutan' => 2, 'kader_id' => $createdKaders[1]->id],
            ['nama_pengurus' => 'Muhammad Rizky Pratama, S.E.', 'jabatan' => 'Bendahara Umum', 'bidang' => 'Pengurus Harian', 'periode' => '2025-2026', 'urutan' => 3, 'kader_id' => $createdKaders[2]->id],
            ['nama_pengurus' => 'Nayla Khusna Maulida', 'jabatan' => 'Ketua KOPRI', 'bidang' => 'Korps PMII Putri (KOPRI)', 'periode' => '2025-2026', 'urutan' => 4, 'kader_id' => $createdKaders[3]->id],
            ['nama_pengurus' => 'Bagus Setiawan', 'jabatan' => 'Ketua Biro Kaderisasi', 'bidang' => 'Biro Kaderisasi & Pengembangan SDM', 'periode' => '2025-2026', 'urutan' => 5, 'kader_id' => $createdKaders[4]->id],
            ['nama_pengurus' => 'Zahra Aulia Putri', 'jabatan' => 'Ketua Biro Media & Informasi', 'bidang' => 'Biro Media, Pers & Komunikasi', 'periode' => '2025-2026', 'urutan' => 6, 'kader_id' => $createdKaders[5]->id],
        ];

        foreach ($structures as $s) {
            ManagementStructure::updateOrCreate(
                ['nama_pengurus' => $s['nama_pengurus'], 'periode' => $s['periode']],
                array_merge($s, ['is_active' => true, 'created_by' => $ketua->id])
            );
        }

        // 5. Sample PDF untuk Arsip Surat Masuk & Keluar
        $samplePdfContent = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n4 0 obj << /Length 62 >> stream\nBT /F1 14 Tf 72 760 Td (Arsip Digital Surat PC PMII Wonosobo) Tj ET\nendstream endobj\n5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\nxref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n0000000353 00000 n \ntrailer << /Size 6 /Root 1 0 R >>\nstartxref\n421\n%%EOF";

        $pdfMasukPath = 'arsip-surat/masuk/2026/surat-undangan-pkc.pdf';
        $pdfKeluarPath = 'arsip-surat/keluar/2026/surat-permohonan-aula.pdf';
        Storage::disk('public')->put($pdfMasukPath, $samplePdfContent);
        Storage::disk('public')->put($pdfKeluarPath, $samplePdfContent);

        Letter::updateOrCreate(
            ['nomor_surat' => '012/PKC-XIII/V-01/A-I/XI/2026'],
            [
                'jenis_surat' => 'masuk',
                'tanggal_surat' => '2026-11-18',
                'perihal' => 'Undangan Rapat Koordinasi Wilayah PKC PMII Jawa Tengah',
                'asal_tujuan' => 'PKC PMII Jawa Tengah',
                'kategori_surat' => 'Undangan',
                'ringkasan' => 'Undangan menghadiri Rakorwil bidang kaderisasi dan kesekretariatan di Semarang.',
                'file_path' => $pdfMasukPath,
                'file_original_name' => 'surat-undangan-pkc.pdf',
                'created_by' => $ketua->id,
            ]
        );

        Letter::updateOrCreate(
            ['nomor_surat' => '045/PC-XIII/V-02/A-I/XII/2026'],
            [
                'jenis_surat' => 'keluar',
                'tanggal_surat' => '2026-12-05',
                'perihal' => 'Permohonan Peminjaman Gedung PCNU Wonosobo untuk PKD',
                'asal_tujuan' => 'Pengurus Cabang Nahdlatul Ulama Kab. Wonosobo',
                'kategori_surat' => 'Permohonan',
                'ringkasan' => 'Permohonan izin pemakaian aula PCNU Wonosobo untuk pelaksanaan Pelatihan Kader Dasar.',
                'file_path' => $pdfKeluarPath,
                'file_original_name' => 'surat-permohonan-aula.pdf',
                'created_by' => $ketua->id,
            ]
        );

        // 6. Contoh Generated Letter
        GeneratedLetter::updateOrCreate(
            ['nomor_surat' => '046/PC-XIII/V-02/A-I/XII/2026'],
            [
                'jenis_template' => 'undangan',
                'lampiran' => '1 (satu) berkas',
                'perihal' => 'Undangan Rapat Pleno Pengurus Cabang & Pembukaan PKD',
                'tanggal_surat' => '2026-12-10',
                'tempat_surat' => 'Wonosobo',
                'tujuan_surat' => 'Ketua Komisariat & Rayon PMII Se-Wonosobo',
                'alamat_tujuan' => 'Di Tempat',
                'isi_surat' => "Assalamu'alaikum Warahmatullahi Wabarakatuh.\nSalam silaturahim teriring do'a kami sampaikan semoga sahabat senantiasa dalam lindungan Allah SWT serta diberikan kelancaran dalam menjalankan aktivitas organisasi dan akademik.\n\nSehubungan dengan agenda Pelatihan Kader Dasar (PKD) dan konsolidasi program kerja PC PMII Wonosobo periode 2025-2026, kami mengundang sahabat untuk menghadiri kegiatan tersebut yang insyaAllah akan dilaksanakan pada:",
                'detail_tambahan' => [
                    'hari_tanggal' => 'Sabtu, 19 Desember 2026',
                    'waktu' => '09.00 WIB - Selesai',
                    'tempat' => 'Aula Gedung PCNU Kabupaten Wonosobo',
                    'agenda' => 'Rapat Koordinasi dan Pembukaan PKD Angkatan XXIV',
                ],
                'nama_penandatangan_1' => 'Ahmad Fauzi, S.Pd.',
                'jabatan_penandatangan_1' => 'Ketua Umum PC PMII Wonosobo',
                'nama_penandatangan_2' => 'Siti Rahmawati, S.H.',
                'jabatan_penandatangan_2' => 'Sekretaris Umum PC PMII Wonosobo',
                'created_by' => $ketua->id,
            ]
        );

        // 7. Data Keuangan (Buku Kas)
        $transactions = [
            ['tanggal_transaksi' => '2026-09-10', 'jenis_transaksi' => 'pemasukan', 'kategori' => 'Kas Organisasi', 'keterangan' => 'Saldo Awal Kas PC PMII Wonosobo Periode 2025-2026', 'nominal' => 4500000],
            ['tanggal_transaksi' => '2026-10-05', 'jenis_transaksi' => 'pemasukan', 'kategori' => 'Iuran Kader', 'keterangan' => 'Iuran Wajib Komisariat Bulan Oktober 2026', 'nominal' => 1750000],
            ['tanggal_transaksi' => '2026-10-18', 'jenis_transaksi' => 'pengeluaran', 'kategori' => 'Operasional Kesekretariatan', 'keterangan' => 'Pengadaan ATK, Kertas Kop Surat, dan Tinta Printer', 'nominal' => 650000],
            ['tanggal_transaksi' => '2026-11-04', 'jenis_transaksi' => 'pemasukan', 'kategori' => 'Dana Hibah / Sponsor', 'keterangan' => 'Dukungan Alumni IKA-PMII Wonosobo untuk Kaderisasi', 'nominal' => 3500000],
            ['tanggal_transaksi' => '2026-11-20', 'jenis_transaksi' => 'pengeluaran', 'kategori' => 'Kegiatan & Kaderisasi', 'keterangan' => 'Biaya Operasional Delegasi Rakorwil Semarang', 'nominal' => 1200000],
            ['tanggal_transaksi' => '2026-12-03', 'jenis_transaksi' => 'pemasukan', 'kategori' => 'Iuran Kader', 'keterangan' => 'Kontribusi Peserta Pelatihan Kader Dasar (PKD)', 'nominal' => 2400000],
            ['tanggal_transaksi' => '2026-12-11', 'jenis_transaksi' => 'pengeluaran', 'kategori' => 'Konsumsi & Akomodasi', 'keterangan' => 'DP Konsumsi dan Perlengkapan Seminar Kebangsaan', 'nominal' => 1450000],
        ];

        foreach ($transactions as $t) {
            FinancialTransaction::updateOrCreate(
                ['tanggal_transaksi' => $t['tanggal_transaksi'], 'keterangan' => $t['keterangan']],
                array_merge($t, ['created_by' => $ketua->id])
            );
        }

        // 8. Berita Organisasi
        $newsItems = [
            [
                'judul' => 'PC PMII Wonosobo Gelar Sekolah Literasi dan Penguatan Gerakan Intelektual Kader',
                'slug' => Str::slug('PC PMII Wonosobo Gelar Sekolah Literasi dan Penguatan Gerakan Intelektual Kader'),
                'ringkasan' => 'Puluhan kader dari berbagai komisariat se-Kabupaten Wonosobo mengikuti Sekolah Literasi guna mengasah kemampuan menulis opini dan riset sosial.',
                'isi' => "Wonosobo — Pengurus Cabang Pergerakan Mahasiswa Islam Indonesia (PC PMII) Wonosobo sukses menyelenggarakan kegiatan Sekolah Literasi Mahasiswa pada akhir pekan lalu di Aula PCNU Wonosobo.\n\nKegiatan ini diikuti oleh kader-kader perwakilan dari Komisariat Al-Asy'ari, Komisariat Dieng Raya, dan Komisariat Nusantara. Dalam sambutannya, Ketua Umum PC PMII Wonosobo menegaskan bahwa tradisi menulis dan riset sosial merupakan napas utama pergerakan mahasiswa.\n\nMelalui pelatihan ini, peserta dibekali teknik penulisan esai kritis, jurnalistik kampus, serta pemetaan isu pembangunan daerah di Kabupaten Wonosobo.",
                'tanggal_publikasi' => '2026-12-08',
                'status' => 'published',
            ],
            [
                'judul' => 'Konsolidasi Kaderisasi: PC PMII Wonosobo Matangkan Persiapan PKD Angkatan XXIV',
                'slug' => Str::slug('Konsolidasi Kaderisasi PC PMII Wonosobo Matangkan Persiapan PKD Angkatan XXIV'),
                'ringkasan' => 'Panitia bersama Biro Kaderisasi merampungkan kurikulum, pemateri, dan administrasi peserta untuk Pelatihan Kader Dasar mendatang.',
                'isi' => "Wonosobo — Biro Kaderisasi PC PMII Wonosobo menggelar rapat koordinasi finalisasi Pelatihan Kader Dasar (PKD) Angkatan XXIV. Agenda kaderisasi jenjang kedua ini dirancang untuk mencetak kader mujahid yang tangguh secara ideologis maupun organisatoris.\n\nPendaftaran dibuka bagi seluruh kader yang telah lulus MAPABA dari komisariat dan rayon di lingkungan PC PMII Wonosobo dengan melampirkan rekomendasi komisariat.",
                'tanggal_publikasi' => '2026-12-02',
                'status' => 'published',
            ],
            [
                'judul' => 'KOPRI PC PMII Wonosobo Luncurkan Ruang Advokasi Perempuan dan Perlindungan Anak',
                'slug' => Str::slug('KOPRI PC PMII Wonosobo Luncurkan Ruang Advokasi Perempuan dan Perlindungan Anak'),
                'ringkasan' => 'KOPRI Wonosobo berkomitmen menghadirkan pendampingan edukatif dan ruang aman bagi mahasiswi dan masyarakat.',
                'isi' => "Wonosobo — Korps PMII Putri (KOPRI) Cabang Wonosobo resmi meluncurkan program Ruang Advokasi Perempuan sebagai wadah edukasi hukum, kesetaraan, dan penguatan kepemimpinan kader putri.\n\nProgram ini menggandeng akademisi dan praktisi hukum di Wonosobo untuk memberikan literasi hak-hak perempuan serta pendampingan komunitas di tingkat desa.",
                'tanggal_publikasi' => '2026-11-24',
                'status' => 'published',
            ],
        ];

        foreach ($newsItems as $n) {
            News::updateOrCreate(
                ['slug' => $n['slug']],
                array_merge($n, ['author_id' => $ketua->id])
            );
        }

        // 9. Agenda Event Organisasi
        $events = [
            [
                'nama_kegiatan' => 'Pelatihan Kader Dasar (PKD) Angkatan XXIV PC PMII Wonosobo',
                'slug' => Str::slug('Pelatihan Kader Dasar PKD Angkatan XXIV PC PMII Wonosobo'),
                'deskripsi' => 'Agenda kaderisasi formal tingkat cabang untuk membentuk kader mujahid PMII yang memiliki kapasitas intelektual, kepemimpinan, dan komitmen keorganisasian.',
                'tanggal_kegiatan' => '2026-12-26 08:00:00',
                'tanggal_selesai' => '2026-12-28 16:00:00',
                'lokasi' => 'Gedung PCNU Kabupaten Wonosobo',
                'status' => 'Akan Datang',
                'is_published' => true,
            ],
            [
                'nama_kegiatan' => 'Dialog Publik & Refleksi Akhir Tahun Pembangunan Wonosobo',
                'slug' => Str::slug('Dialog Publik Refleksi Akhir Tahun Pembangunan Wonosobo'),
                'deskripsi' => 'Forum diskusi terbuka bersama akademisi, organisasi kepemudaan, dan pemerintah daerah membahas isu lingkungan Dieng dan ekonomi kreatif pemuda.',
                'tanggal_kegiatan' => '2026-12-30 13:00:00',
                'tanggal_selesai' => '2026-12-30 17:00:00',
                'lokasi' => 'Pendopo Kabupaten Wonosobo',
                'status' => 'Akan Datang',
                'is_published' => true,
            ],
            [
                'nama_kegiatan' => 'Sekolah Administrasi dan Digitalisasi Kesekretariatan Komisariat',
                'slug' => Str::slug('Sekolah Administrasi dan Digitalisasi Kesekretariatan Komisariat'),
                'deskripsi' => 'Pelatihan tata kelola surat-menyurat resmi PMII, pengarsipan digital, dan pelaporan keuangan transparan bagi sekretaris dan bendahara komisariat.',
                'tanggal_kegiatan' => '2026-12-15 19:00:00',
                'tanggal_selesai' => '2026-12-15 21:30:00',
                'lokasi' => 'Sekretariat PC PMII Wonosobo, Kalibeber',
                'status' => 'Berlangsung',
                'is_published' => true,
            ],
            [
                'nama_kegiatan' => 'MAPABA Raya Komisariat Al-Asy\'ari Tahun 2026',
                'slug' => Str::slug('MAPABA Raya Komisariat Al-Asyari Tahun 2026'),
                'deskripsi' => 'Masa Penerimaan Anggota Baru bagi mahasiswa baru UNSIQ Jawa Tengah di Wonosobo.',
                'tanggal_kegiatan' => '2026-10-18 08:00:00',
                'tanggal_selesai' => '2026-10-20 15:00:00',
                'lokasi' => 'Kampus UNSIQ Kalibeber',
                'status' => 'Selesai',
                'is_published' => true,
            ],
        ];

        foreach ($events as $e) {
            Event::updateOrCreate(
                ['slug' => $e['slug']],
                array_merge($e, ['created_by' => $ketua->id])
            );
        }

        // 10. Aktivitas Awal
        if (ActivityLog::count() === 0) {
            ActivityLog::record('Sistem', 'init', 'Inisialisasi data awal SIMO & Kesekretariatan PC PMII Wonosobo', $ketua->id);
            ActivityLog::record('Kader', 'create', 'Menambahkan 6 data kader dan riwayat kaderisasi (MAPABA, PKD, PKL)', $ketua->id);
            ActivityLog::record('Keuangan', 'create', 'Mencatat 7 transaksi kas awal organisasi PC PMII Wonosobo', $ketua->id);
            ActivityLog::record('Kesekretariatan', 'create', 'Mengarsipkan 2 dokumen surat masuk dan keluar beserta template surat', $ketua->id);
        }
    }
}
