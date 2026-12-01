<?php

namespace Tests\Feature;

use App\Models\AgendaKegiatan;
use App\Models\Berita;
use App\Models\ErrorLog;
use App\Models\GaleriAlbum;
use App\Models\JadwalEkaristi;
use App\Models\KategoriBerita;
use App\Models\Renungan;
use App\Models\User;
use App\Services\ErrorReporterService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UasSemanticTest extends TestCase
{
    protected ?User $admin = null;
    protected ?User $romo = null;
    protected ?User $komsos = null;
    protected string $defaultPassword;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::whereHas('role', fn($q) => $q->where('name', 'admin_sekretariat'))->first();
        $this->romo = User::whereHas('role', fn($q) => $q->where('name', 'romo_paroki'))->first();
        $this->komsos = User::whereHas('role', fn($q) => $q->where('name', 'tim_komsos'))->first();
        $this->defaultPassword = env('INITIAL_APP_PASSWORD', 'ParokiWonosobo2026!');
    }

    // =========================================================================
    // KELOMPOK 1: AUTENTIKASI & OTORISASI ROLE (SEMANTIC SECURITY)
    // =========================================================================

    public function test_romo_paroki_cannot_access_user_management_module(): void
    {
        $this->assertNotNull($this->romo);
        $response = $this->actingAs($this->romo)->get(route('admin.users.index'));
        $response->assertStatus(403);
    }

    public function test_romo_paroki_cannot_access_komsos_berita_management_module(): void
    {
        $this->assertNotNull($this->romo);
        $response = $this->actingAs($this->romo)->get(route('komsos.berita.index'));
        $response->assertStatus(403);
    }

    public function test_romo_paroki_cannot_access_admin_audit_logs_module(): void
    {
        $this->assertNotNull($this->romo);
        $response = $this->actingAs($this->romo)->get(route('admin.audit_logs'));
        $response->assertStatus(403);
    }

    public function test_tim_komsos_cannot_access_user_management_or_audit_logs(): void
    {
        $this->assertNotNull($this->komsos);

        $responseUser = $this->actingAs($this->komsos)->get(route('admin.users.index'));
        $responseUser->assertStatus(403);

        $responseAudit = $this->actingAs($this->komsos)->get(route('admin.audit_logs'));
        $responseAudit->assertStatus(403);
    }

    public function test_failed_login_records_activity_log_with_login_failed_event(): void
    {
        $invalidEmail = 'percobaan.ilegal@parokiwonosobo.org';

        $response = $this->post('/login', [
            'email' => $invalidEmail,
            'password' => 'PasswordSalahTotal123!',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertDatabaseHas('activity_logs', [
            'event' => 'LOGIN_FAILED',
            'module' => 'Auth',
            'user_name' => $invalidEmail,
        ]);
    }

    // =========================================================================
    // KELOMPOK 2: VALIDASI LOGIKA BISNIS & BOUNDARY CASES
    // =========================================================================

    public function test_agenda_validation_rejects_end_date_before_start_date(): void
    {
        $this->assertNotNull($this->admin);

        $response = $this->actingAs($this->admin)->post(route('admin.agenda.store'), [
            'nama_kegiatan' => 'Kegiatan Semantic Error Test',
            'kategori_kegiatan' => 'Pastoral',
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-05', // Tanggal selesai mendahului tanggal mulai
            'lokasi' => 'Aula Paroki',
            'deskripsi' => 'Pengujian boundary case tanggal selesai tidak logis.',
        ]);

        $response->assertSessionHasErrors('tanggal_selesai');
    }

    public function test_jadwal_validation_rejects_invalid_time_format(): void
    {
        $this->assertNotNull($this->admin);

        $response = $this->actingAs($this->admin)->post(route('admin.jadwal.store'), [
            'nama_perayaan' => 'Misa Jam Tidak Logis',
            'tipe_perayaan' => 'harian',
            'waktu_mulai' => '25:99', // Format jam tidak masuk akal
            'bahasa' => 'Bahasa Indonesia',
        ]);

        $response->assertSessionHasErrors('waktu_mulai');
    }

    public function test_berita_validation_rejects_non_image_file_upload(): void
    {
        Storage::fake('public');
        $this->assertNotNull($this->komsos);
        $kategori = KategoriBerita::first();

        $fakePdf = UploadedFile::fake()->create('dokumen_palsu.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->komsos)->post(route('komsos.berita.store'), [
            'judul' => 'Berita Uji Upload Ekstensi Palsu',
            'kategori_berita_id' => $kategori->id,
            'isi' => 'Konten berita uji coba.',
            'status' => 'draft',
            'gambar_sampul' => $fakePdf,
        ]);

        $response->assertSessionHasErrors('gambar_sampul');
    }

    public function test_galeri_validation_rejects_non_image_photo_upload(): void
    {
        Storage::fake('public');
        $this->assertNotNull($this->komsos);
        $album = GaleriAlbum::first() ?? GaleriAlbum::create([
            'judul' => 'Album Uji ' . uniqid(),
            'slug' => 'album-uji-' . uniqid(),
            'status' => 'published',
            'user_id' => $this->komsos->id,
        ]);

        $fakeText = UploadedFile::fake()->create('script_berbahaya.sh', 100, 'text/plain');

        $response = $this->actingAs($this->komsos)->post(route('komsos.galeri.upload', $album->id), [
            'foto' => $fakeText,
            'caption' => 'Uji upload non-gambar',
        ]);

        $response->assertSessionHasErrors('foto');
    }

    public function test_berita_validation_rejects_empty_or_whitespace_only_title(): void
    {
        $this->assertNotNull($this->komsos);
        $kategori = KategoriBerita::first();

        $response = $this->actingAs($this->komsos)->post(route('komsos.berita.store'), [
            'judul' => '    ', // Hanya spasi kosong
            'kategori_berita_id' => $kategori->id,
            'isi' => 'Konten tanpa judul yang valid.',
            'status' => 'draft',
        ]);

        $response->assertSessionHasErrors('judul');
    }

    public function test_non_existent_berita_or_renungan_returns_clean_404_not_500(): void
    {
        // 1. Berita yang tidak ada harus 404 bersih
        $responseBerita = $this->get('/berita/slug-fiktif-tidak-pernah-ada-' . uniqid());
        $responseBerita->assertStatus(404);

        // 2. Renungan yang tidak ada harus 404 bersih
        $responseRenungan = $this->get('/renungan-gembala/slug-fiktif-tidak-pernah-ada-' . uniqid());
        $responseRenungan->assertStatus(404);
    }

    public function test_public_berita_pagination_handles_out_of_bounds_page_gracefully(): void
    {
        // Mengakses halaman pagination yang melebihi jumlah data (misal ?page=999)
        $response = $this->get('/berita?page=999');
        $response->assertStatus(200);
        $response->assertSee('Menampilkan');
        $response->assertSee('data dari total');
        $response->assertSee('Belum ada berita yang dipublikasikan.');
        $response->assertDontSee('Server Error');
    }

    // =========================================================================
    // KELOMPOK 3: INTEGRITAS LOGGING & ERROR REPORTING
    // =========================================================================

    public function test_login_and_logout_records_activity_logs_cleanly(): void
    {
        $this->assertNotNull($this->admin);

        // Login
        $loginRes = $this->post('/login', [
            'email' => $this->admin->email,
            'password' => $this->defaultPassword,
        ]);
        $loginRes->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'event' => 'LOGIN',
            'module' => 'Auth',
            'user_name' => $this->admin->name,
        ]);

        // Logout
        $logoutRes = $this->actingAs($this->admin)->post('/logout');
        $logoutRes->assertRedirect('/');

        $this->assertDatabaseHas('activity_logs', [
            'event' => 'LOGOUT',
            'module' => 'Auth',
            'user_name' => $this->admin->name,
        ]);
    }

    public function test_crud_operations_record_create_and_delete_activity_logs(): void
    {
        $this->assertNotNull($this->admin);

        // Create Jadwal
        $jadwal = JadwalEkaristi::create([
            'nama_perayaan' => 'Misa Uji Integritas ' . uniqid(),
            'tipe_perayaan' => 'harian',
            'hari' => 'Rabu',
            'waktu_mulai' => '06:00:00',
            'bahasa' => 'Bahasa Jawa',
            'is_aktif' => true,
            'created_by' => $this->admin->id,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'event' => 'CREATE',
            'module' => 'Jadwal Misa',
        ]);

        // Delete Jadwal
        $jadwal->delete();

        $this->assertDatabaseHas('activity_logs', [
            'event' => 'DELETE',
            'module' => 'Jadwal Misa',
        ]);
    }

    public function test_unhandled_server_exception_records_in_error_logs(): void
    {
        $testMsg = 'Semantic Test Unhandled Exception ' . uniqid();
        $ex = new \RuntimeException($testMsg);

        ErrorReporterService::report($ex);

        $this->assertDatabaseHas('error_logs', [
            'exception_class' => \RuntimeException::class,
            'message' => $testMsg,
            'level' => 'ERROR',
            'is_resolved' => false,
        ]);
    }

    public function test_database_audit_triggers_record_engine_level_changes_on_mysql(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            $this->markTestSkipped('MySQL Triggers only testable on MySQL database.');
        }

        $this->assertNotNull($this->komsos);
        $kategori = KategoriBerita::first();

        // 1. Direct INSERT trigger check on beritas
        $berita = Berita::create([
            'kategori_berita_id' => $kategori->id,
            'user_id' => $this->komsos->id,
            'judul' => 'Berita Trigger Semantic Test ' . uniqid(),
            'slug' => 'berita-trigger-semantic-' . uniqid(),
            'isi' => 'Konten pengujian trigger engine MySQL.',
            'status' => 'draft',
        ]);

        $this->assertDatabaseHas('db_audit_logs', [
            'table_name' => 'beritas',
            'record_id' => $berita->id,
            'action' => 'INSERT',
        ]);

        // 2. Direct UPDATE trigger check on beritas (via soft-delete update)
        $beritaId = $berita->id;
        $berita->delete(); // Soft-delete adalah operasi UPDATE pada kolom deleted_at

        $this->assertDatabaseHas('db_audit_logs', [
            'table_name' => 'beritas',
            'record_id' => $beritaId,
            'action' => 'UPDATE',
        ]);

        // 3. Direct DELETE trigger check on beritas (via permanent forceDelete)
        $berita->forceDelete();

        $this->assertDatabaseHas('db_audit_logs', [
            'table_name' => 'beritas',
            'record_id' => $beritaId,
            'action' => 'DELETE',
        ]);
    }

    // =========================================================================
    // KELOMPOK 4: INTEGRITAS ALAMAT & LINK PUBLIK
    // =========================================================================

    public function test_whatsapp_link_points_to_correct_format_across_pages(): void
    {
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertSee('https://wa.me/62', false);
        $homeRes->assertSee('target="_blank"', false);
        $homeRes->assertSee('rel="noopener noreferrer"', false);

        $profilRes = $this->get('/profil-dan-sejarah');
        $profilRes->assertStatus(200);
        $profilRes->assertSee('https://wa.me/62', false);
    }

    public function test_official_church_address_is_displayed_consistently(): void
    {
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertSee('Jl. Pemuda No. 10', false);
        $homeRes->assertSee('Jl. Pemuda No.10', false);
        // Pastikan alamat lama yang salah tidak pernah muncul di beranda
        $homeRes->assertDontSee('Jl. Letjen S. Parman');

        $profilRes = $this->get('/profil-dan-sejarah');
        $profilRes->assertStatus(200);
        $profilRes->assertSee('Jl. Pemuda No.10', false);
        $profilRes->assertDontSee('Jl. Letjen S. Parman');
    }
}
