<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\FinancialTransaction;
use App\Models\GeneratedLetter;
use App\Models\Kader;
use App\Models\Letter;
use App\Models\ManagementStructure;
use App\Models\News;
use App\Models\OrganizationSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlackBoxSystemTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Ahmad Fauzi, S.Pd.',
            'username' => 'admin',
            'email' => 'admin@pmiiwonosobo.or.id',
            'role' => User::ROLE_ADMINISTRATOR,
            'jabatan_label' => 'Ketua PC PMII Wonosobo',
            'password' => Hash::make('password123'),
        ]);

        OrganizationSetting::create([
            'nama_organisasi' => 'PC PMII Wonosobo',
            'tagline' => 'Dzikir, Fikir, dan Amal Sholeh',
            'deskripsi_singkat' => 'Organisasi mahasiswa Islam di Kabupaten Wonosobo.',
            'sejarah' => 'Sejarah PMII Wonosobo.',
            'visi' => 'Visi PMII Wonosobo.',
            'misi' => 'Misi PMII Wonosobo.',
            'tujuan_organisasi' => 'Tujuan PMII.',
            'periode_aktif' => '2025-2026',
            'alamat' => 'Jl. KH. Abdurrahman Wahid Km. 03 Wonosobo',
            'email' => 'sekretariat@pmiiwonosobo.or.id',
            'telepon' => '(0286) 321456',
            'ketua_nama' => 'Ahmad Fauzi, S.Pd.',
            'ketua_jabatan' => 'Ketua Umum',
            'sekretaris_nama' => 'Siti Rahmawati, S.H.',
            'sekretaris_jabatan' => 'Sekretaris Umum',
        ]);
    }

    public function test_guest_can_access_all_public_pages_but_cannot_access_admin_routes(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('PC PMII Wonosobo');
        $this->get('/profil')->assertStatus(200)->assertSee('Sejarah');
        $this->get('/struktur')->assertStatus(200)->assertSee('Struktur Kepengurusan');
        $this->get('/berita')->assertStatus(200);
        $this->get('/agenda')->assertStatus(200);
        $this->get('/kontak')->assertStatus(200)->assertSee('sekretariat@pmiiwonosobo.or.id');
        $this->get('/login')->assertStatus(200);

        $protectedRoutes = [
            '/admin/dashboard',
            '/admin/kaders',
            '/admin/structures',
            '/admin/letters',
            '/admin/letter-generator',
            '/admin/finances',
            '/admin/news',
            '/admin/events',
            '/admin/settings',
        ];

        foreach ($protectedRoutes as $route) {
            $this->get($route)->assertRedirect('/login');
        }
    }

    public function test_non_administrator_user_is_blocked_from_admin_dashboard(): void
    {
        $nonAdmin = User::create([
            'name' => 'Non Admin',
            'username' => 'guestuser',
            'email' => 'guest@pmiiwonosobo.or.id',
            'role' => 'guest',
            'password' => Hash::make('secret123'),
        ]);

        $this->actingAs($nonAdmin)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_administrator_login_validation_login_with_username_and_email_and_logout(): void
    {
        // Password salah
        $this->post('/login', [
            'login' => 'admin',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('login');

        // Login via username
        $this->post('/login', [
            'login' => 'admin',
            'password' => 'password123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($this->admin);
        $this->get('/admin/dashboard')->assertStatus(200);

        // Logout
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/admin/dashboard')->assertRedirect('/login');

        // Login via email
        $this->post('/login', [
            'login' => 'admin@pmiiwonosobo.or.id',
            'password' => 'password123',
        ])->assertRedirect('/admin/dashboard');
    }

    public function test_kader_crud_search_filter_and_histories(): void
    {
        $this->actingAs($this->admin);

        // Create
        $response = $this->post('/admin/kaders', [
            'nim' => '2025150099',
            'nama_lengkap' => 'Budi Santoso',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Wonosobo',
            'tanggal_lahir' => '2004-06-15',
            'alamat' => 'Mojotengah, Wonosobo',
            'nomor_telepon' => '081234567899',
            'email' => 'budi@example.com',
            'asal_universitas' => 'UNSIQ Wonosobo',
            'fakultas' => 'Fakultas Teknik',
            'komisariat' => 'Komisariat Al-Asy\'ari',
            'jenjang_kaderisasi' => 'PKD',
            'tahun_masuk' => 2023,
            'histories' => [
                'MAPABA' => ['status' => 'Lulus', 'tahun_pelaksanaan' => '2023', 'lokasi_pelaksanaan' => 'Wonosobo', 'penyelenggara' => 'PR Teknik'],
                'PKD' => ['status' => 'Lulus', 'tahun_pelaksanaan' => '2025', 'lokasi_pelaksanaan' => 'Kalibeber', 'penyelenggara' => 'PK Al-Asy\'ari'],
                'PKL' => ['status' => 'Belum'],
            ],
        ]);
        $response->assertRedirect('/admin/kaders');

        $kader = Kader::where('nim', '2025150099')->firstOrFail();
        $this->assertDatabaseHas('kaderisasi_histories', [
            'kader_id' => $kader->id,
            'jenjang' => 'PKD',
            'status' => 'Lulus',
        ]);

        // Search & filter
        $this->get('/admin/kaders?q=Budi&komisariat=Komisariat+Al-Asy%27ari&fakultas=Fakultas+Teknik')
            ->assertStatus(200)
            ->assertSee('Budi Santoso');

        // Detail page
        $this->get("/admin/kaders/{$kader->id}")
            ->assertStatus(200)
            ->assertSee('2025150099')
            ->assertSee('PK Al-Asy\'ari');

        // Update
        $this->put("/admin/kaders/{$kader->id}", [
            'nim' => '2025150099',
            'nama_lengkap' => 'Budi Santoso, S.Kom.',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Wonosobo',
            'tanggal_lahir' => '2004-06-15',
            'alamat' => 'Mojotengah, Wonosobo',
            'nomor_telepon' => '081234567899',
            'email' => 'budi@example.com',
            'asal_universitas' => 'UNSIQ Wonosobo',
            'fakultas' => 'Fakultas Teknik',
            'komisariat' => 'Komisariat Al-Asy\'ari',
            'jenjang_kaderisasi' => 'PKL',
            'tahun_masuk' => 2023,
            'histories' => [
                'MAPABA' => ['status' => 'Lulus', 'tahun_pelaksanaan' => '2023'],
                'PKD' => ['status' => 'Lulus', 'tahun_pelaksanaan' => '2025'],
                'PKL' => ['status' => 'Lulus', 'tahun_pelaksanaan' => '2026'],
            ],
        ])->assertRedirect("/admin/kaders/{$kader->id}");

        $this->assertDatabaseHas('kaders', ['id' => $kader->id, 'nama_lengkap' => 'Budi Santoso, S.Kom.']);

        // Delete
        $this->delete("/admin/kaders/{$kader->id}")->assertRedirect('/admin/kaders');
        $this->assertDatabaseMissing('kaders', ['id' => $kader->id]);
    }

    public function test_structure_crud_and_public_visibility(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/structures', [
            'nama_pengurus' => 'Dewi Lestari',
            'jabatan' => 'Wakil Sekretaris',
            'bidang' => 'Pengurus Harian',
            'periode' => '2025-2026',
            'urutan' => 4,
            'is_active' => '1',
        ])->assertRedirect('/admin/structures');

        $structure = ManagementStructure::where('nama_pengurus', 'Dewi Lestari')->firstOrFail();

        // Public struktur page reflects new entry
        $this->get('/struktur')->assertStatus(200)->assertSee('Dewi Lestari')->assertSee('Wakil Sekretaris');

        // Edit & delete
        $this->put("/admin/structures/{$structure->id}", [
            'nama_pengurus' => 'Dewi Lestari, S.Pd.',
            'jabatan' => 'Sekretaris II',
            'bidang' => 'Pengurus Harian',
            'periode' => '2025-2026',
            'urutan' => 4,
            'is_active' => '1',
        ])->assertRedirect('/admin/structures');

        $this->assertDatabaseHas('management_structures', ['id' => $structure->id, 'jabatan' => 'Sekretaris II']);

        $this->delete("/admin/structures/{$structure->id}")->assertRedirect('/admin/structures');
        $this->assertDatabaseMissing('management_structures', ['id' => $structure->id]);
    }

    public function test_letter_archive_upload_validation_search_and_download(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        // Reject non-PDF
        $badFile = UploadedFile::fake()->create('image.jpg', 100, 'image/jpeg');
        $this->post('/admin/letters', [
            'jenis_surat' => 'masuk',
            'nomor_surat' => '001/TEST/2026',
            'tanggal_surat' => '2026-12-10',
            'perihal' => 'Test Invalid File',
            'asal_tujuan' => 'PKC Jateng',
            'kategori_surat' => 'Undangan',
            'dokumen' => $badFile,
        ])->assertSessionHasErrors('dokumen');

        // Upload valid PDF
        $pdfFile = UploadedFile::fake()->create('undangan-resmi.pdf', 120, 'application/pdf');
        $this->post('/admin/letters', [
            'jenis_surat' => 'masuk',
            'nomor_surat' => '099/PKC/XII/2026',
            'tanggal_surat' => '2026-12-12',
            'perihal' => 'Undangan Konfercab',
            'asal_tujuan' => 'PKC PMII Jawa Tengah',
            'kategori_surat' => 'Undangan',
            'dokumen' => $pdfFile,
        ])->assertRedirect('/admin/letters');

        $letter = Letter::where('nomor_surat', '099/PKC/XII/2026')->firstOrFail();
        Storage::disk('public')->assertExists($letter->file_path);

        // Search & filter
        $this->get('/admin/letters?q=Konfercab&jenis_surat=masuk')
            ->assertStatus(200)
            ->assertSee('099/PKC/XII/2026');

        // Download
        $this->get("/admin/letters/{$letter->id}/download")
            ->assertStatus(200)
            ->assertDownload('undangan-resmi.pdf');

        // Delete removes record and file
        $path = $letter->file_path;
        $this->delete("/admin/letters/{$letter->id}")->assertRedirect('/admin/letters');
        $this->assertDatabaseMissing('letters', ['id' => $letter->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_letter_generator_creates_preview_pdf_and_optional_archive(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        foreach (array_keys(GeneratedLetter::TEMPLATES) as $tpl) {
            $nomor = "100/PC-{$tpl}/XII/2026";
            $this->post('/admin/letter-generator', [
                'jenis_template' => $tpl,
                'nomor_surat' => $nomor,
                'lampiran' => '-',
                'perihal' => "Perihal {$tpl}",
                'tanggal_surat' => '2026-12-15',
                'tempat_surat' => 'Wonosobo',
                'tujuan_surat' => 'Ketua Komisariat Al-Asy\'ari',
                'alamat_tujuan' => 'Di Tempat',
                'isi_surat' => 'Isi surat resmi PMII.',
                'nama_penandatangan_1' => 'Ahmad Fauzi, S.Pd.',
                'jabatan_penandatangan_1' => 'Ketua Umum',
                'nama_penandatangan_2' => 'Siti Rahmawati, S.H.',
                'jabatan_penandatangan_2' => 'Sekretaris Umum',
                'simpan_ke_arsip' => $tpl === 'undangan' ? '1' : '0',
            ])->assertRedirect();
        }

        $generated = GeneratedLetter::where('jenis_template', 'undangan')->firstOrFail();
        $this->assertNotNull($generated->letter_id);
        $this->assertDatabaseHas('letters', ['id' => $generated->letter_id, 'jenis_surat' => 'keluar']);

        // Preview & PDF download
        $this->get("/admin/letter-generator/{$generated->id}")
            ->assertStatus(200)
            ->assertSee($generated->nomor_surat);

        $pdfResponse = $this->get("/admin/letter-generator/{$generated->id}/pdf");
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
    }

    public function test_finance_crud_balance_calculation_and_pdf_report(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        // Form input pengeluaran tetap menampilkan field Jenis Transaksi, namun tanpa opsi Pemasukan (Debit)
        $this->get('/admin/finances/create?jenis=pengeluaran')
            ->assertStatus(200)
            ->assertSee('Jenis Transaksi')
            ->assertSee('Pengeluaran (Kredit)')
            ->assertDontSee('Pemasukan (Debit)');

        // Bukti transaksi wajib diunggah saat input transaksi baru
        $this->post('/admin/finances', [
            'tanggal_transaksi' => '2026-12-01',
            'jenis_transaksi' => 'pemasukan',
            'kategori' => 'Kas Organisasi',
            'keterangan' => 'Tanpa Bukti',
            'nominal' => 5000000,
        ])->assertSessionHasErrors('bukti');

        // Pemasukan 5.000.000
        $this->post('/admin/finances', [
            'tanggal_transaksi' => '2026-12-01',
            'jenis_transaksi' => 'pemasukan',
            'kategori' => 'Kas Organisasi',
            'keterangan' => 'Dana Awal Desember',
            'nominal' => 5000000,
            'bukti' => UploadedFile::fake()->create('bukti-masuk.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/admin/finances');

        // Pengeluaran 1.250.000
        $this->post('/admin/finances', [
            'tanggal_transaksi' => '2026-12-05',
            'jenis_transaksi' => 'pengeluaran',
            'kategori' => 'Operasional Kesekretariatan',
            'keterangan' => 'Cetak Administrasi',
            'nominal' => 1250000,
            'bukti' => UploadedFile::fake()->image('nota-pengeluaran.jpg'),
        ])->assertRedirect('/admin/finances');

        // Saldo = 5.000.000 - 1.250.000 = 3.750.000
        $this->get('/admin/finances')
            ->assertStatus(200)
            ->assertSee('3.750.000');

        // Dashboard also shows dynamic saldo & stats
        $this->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('3.750.000');

        // Laporan bulanan & tahunan
        $this->get('/admin/finances/report?mode=bulanan&bulan=12&tahun=2026')
            ->assertStatus(200)
            ->assertSee('Dana Awal Desember');

        $this->get('/admin/finances/report?mode=tahunan&tahun=2026')
            ->assertStatus(200)
            ->assertSee('Cetak Administrasi');

        // PDF Export
        $pdf = $this->get('/admin/finances/report/pdf?mode=bulanan&bulan=12&tahun=2026');
        $pdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdf->headers->get('content-type'));

        // Edit & Delete
        $trx = FinancialTransaction::where('keterangan', 'Cetak Administrasi')->firstOrFail();
        $this->put("/admin/finances/{$trx->id}", [
            'tanggal_transaksi' => '2026-12-05',
            'jenis_transaksi' => 'pengeluaran',
            'kategori' => 'Operasional Kesekretariatan',
            'keterangan' => 'Cetak Administrasi Revisi',
            'nominal' => 1000000,
        ])->assertRedirect('/admin/finances');

        $this->get('/admin/finances')->assertSee('4.000.000');

        $this->delete("/admin/finances/{$trx->id}")->assertRedirect('/admin/finances');
        $this->assertDatabaseMissing('financial_transactions', ['id' => $trx->id]);
    }

    public function test_news_events_and_website_settings_reflect_on_public_pages(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        // Create published news & draft news
        $this->post('/admin/news', [
            'judul' => 'Pelantikan PC PMII Wonosobo 2026',
            'ringkasan' => 'Pelantikan pengurus cabang berlangsung khidmat.',
            'isi' => 'Isi lengkap berita pelantikan.',
            'tanggal_publikasi' => '2026-12-15',
            'status' => 'published',
            'gambar' => UploadedFile::fake()->image('pelantikan.jpg'),
        ])->assertRedirect('/admin/news');

        $this->post('/admin/news', [
            'judul' => 'Berita Rahasia Draft',
            'isi' => 'Belum terbit.',
            'tanggal_publikasi' => '2026-12-15',
            'status' => 'draft',
        ])->assertRedirect('/admin/news');

        $published = News::where('judul', 'Pelantikan PC PMII Wonosobo 2026')->firstOrFail();

        $this->get('/berita')
            ->assertStatus(200)
            ->assertSee('Pelantikan PC PMII Wonosobo 2026')
            ->assertDontSee('Berita Rahasia Draft');

        $this->get("/berita/{$published->slug}")
            ->assertStatus(200)
            ->assertSee('Isi lengkap berita pelantikan.');

        // Create Event
        $this->post('/admin/events', [
            'nama_kegiatan' => 'Harlah PMII ke-66 Wonosobo',
            'deskripsi' => 'Peringatan hari lahir PMII di Wonosobo.',
            'tanggal_kegiatan' => '2026-12-28T09:00',
            'lokasi' => 'Alun-alun Wonosobo',
            'status' => 'Akan Datang',
            'is_published' => '1',
        ])->assertRedirect('/admin/events');

        $this->get('/agenda')
            ->assertStatus(200)
            ->assertSee('Harlah PMII ke-66 Wonosobo')
            ->assertSee('Alun-alun Wonosobo');

        // Update Website Settings
        $this->put('/admin/settings', [
            'nama_organisasi' => 'PC PMII Wonosobo Resmi',
            'periode_aktif' => '2025-2027',
            'alamat' => 'Jl. Merdeka No. 10 Wonosobo',
            'email' => 'kontak@pmiiwonosobo.or.id',
        ])->assertRedirect('/admin/settings');

        $this->get('/kontak')
            ->assertStatus(200)
            ->assertSee('Jl. Merdeka No. 10 Wonosobo')
            ->assertSee('kontak@pmiiwonosobo.or.id');
    }
}
