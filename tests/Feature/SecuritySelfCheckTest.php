<?php

namespace Tests\Feature;

use App\Models\AkunSekolah;
use App\Services\VercelBlobService;
use App\Support\Pii;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SecuritySelfCheckTest extends TestCase
{
    public function test_login_page_has_security_headers_and_local_assets(): void
    {
        $res = $this->get('/login');

        $res->assertOk();
        $res->assertHeader('X-Content-Type-Options', 'nosniff');
        $res->assertHeader('X-Frame-Options', 'DENY');
        $res->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $csp = $res->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", (string) $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", (string) $csp);
        $this->assertStringContainsString('https://challenges.cloudflare.com', (string) $csp);

        $body = $res->getContent();
        $this->assertStringContainsString('cf-turnstile', $body);
        $this->assertStringNotContainsString('cdn.jsdelivr.net', $body);
        $this->assertStringNotContainsString('cdn.tailwindcss.com', $body);
    }

    public function test_wrong_login_is_redirected_with_error_not_500(): void
    {
        $res = $this->post('/login', ['npsn' => '99999999', 'password' => 'salah']);
        $res->assertStatus(302);
        $res->assertSessionHasErrors('npsn');
    }

    public function test_authenticated_pages_use_local_assets_and_headers(): void
    {
        $user = AkunSekolah::where('is_active', true)->firstOrFail();
        $this->actingAs($user);

        foreach (['/dashboard', '/data-industri', '/alumni-bekerja'] as $url) {
            $res = $this->get($url);
            $res->assertOk();
            $body = $res->getContent();
            $this->assertStringNotContainsString('cdn.jsdelivr.net', $body, $url);
            $this->assertStringNotContainsString('cdn.tailwindcss.com', $body, $url);
            $this->assertNotNull($res->headers->get('Content-Security-Policy'), $url);
        }

        $dash = $this->get('/dashboard');
        $this->assertStringContainsString('/js/alpine.min.js', $dash->getContent());
        $this->assertStringContainsString('/js/chart.umd.min.js', $dash->getContent());
    }

    public function test_alumni_export_still_streams_xlsx(): void
    {
        $user = AkunSekolah::where('is_active', true)->firstOrFail();
        $this->actingAs($user);

        $res = $this->get('/alumni-bekerja/export');
        $res->assertOk();
        $content = $res->streamedContent();
        $this->assertStringStartsWith('PK', $content); // xlsx = zip
    }

    public function test_super_admin_dashboard_uses_local_assets(): void
    {
        $sa = DB::table('super_admins')->first();
        Auth::guard('super_admin')->loginUsingId($sa->id);

        $res = $this->get('/super-admin/dashboard');
        $res->assertOk();
        $body = $res->getContent();
        $this->assertStringContainsString('/js/tailwind.js', $body);
        $this->assertStringContainsString('/js/alpine.min.js', $body);
        $this->assertStringNotContainsString('cdn.tailwindcss.com', $body);
        $this->assertStringNotContainsString('cdn.jsdelivr.net', $body);
    }

    public function test_pii_columns_are_encrypted_at_rest_and_decrypted_on_read(): void
    {
        if (Pii::TABLES === []) {
            $this->markTestSkipped('Enkripsi PII nonaktif.');
        }
        $pdo = DB::connection()->getPdo();
        $id = DB::table('peserta_didik_aktif')->insertGetId([
            'npsn' => '30403017', 'nama' => 'TES ENKRIPSI', 'nisn' => '0000000001',
            'nik' => '6401010101010001', 'hp' => '081234567890',
            'konsentrasi_keahlian' => 'RPL', 'kelas' => 'X', 'tahun_ajaran' => '2026/2027',
        ]);

        try {
            // Raw DB (tanpa lapisan dekripsi) harus ciphertext
            $q = DB::connection()->getDriverName() === 'mysql' ? '`' : '"';
            $st = $pdo->prepare("select {$q}nik{$q} as v from {$q}peserta_didik_aktif{$q} where {$q}id{$q} = ?");
            $st->execute([$id]);
            $raw = $st->fetch(\PDO::FETCH_OBJ)->v;
            $this->assertStringStartsWith('eyJpdiI', (string) $raw);

            // Baca lewat query builder -> plaintext
            $row = DB::table('peserta_didik_aktif')->where('id', $id)->first();
            $this->assertSame('6401010101010001', $row->nik);

            // Update -> terenkripsi lagi
            DB::table('peserta_didik_aktif')->where('id', $id)->update(['nik' => '9999888877776666']);
            $this->assertSame('9999888877776666', DB::table('peserta_didik_aktif')->where('id', $id)->value('nik'));

            // Halaman detail menampilkan plaintext
            $user = DB::table('akun_sekolah')->where('npsn', '30403017')->first();
            $this->actingAs(AkunSekolah::find($user->id));
            $page = $this->get('/peserta-aktif/' . $id);
            $page->assertOk();
            $this->assertStringContainsString('9999888877776666', $page->getContent());
        } finally {
            DB::table('peserta_didik_aktif')->where('id', $id)->delete();
        }
    }

    public function test_super_admin_login_redirects_to_super_admin_dashboard_not_intended_school_url(): void
    {
        DB::table('super_admins')->insert([
            'name' => 'Test SA', 'email' => 'sectest@example.test',
            'password' => bcrypt('rahasia123'), 'is_active' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        try {
            // Simulasikan sisa url.intended milik guard sekolah
            $res = $this->withSession(['url.intended' => '/dashboard'])
                ->post('/super-admin/login', ['email' => 'sectest@example.test', 'password' => 'rahasia123']);

            $res->assertRedirect(route('super-admin.dashboard'));
            $this->assertTrue(Auth::guard('super_admin')->check());
        } finally {
            DB::table('super_admins')->where('email', 'sectest@example.test')->delete();
        }
    }

    public function test_blob_upload_uses_random_filename(): void
    {
        config(['services.vercel-blob.token' => 'test-token', 'services.vercel-blob.store_id' => 'store_test123']);
        Http::fake();

        $file = UploadedFile::fake()->create('../../evil name.csv', 1, 'text/csv');
        $name = (new VercelBlobService())->upload('csv', $file);

        $this->assertMatchesRegularExpression('#^csv/[0-9a-f-]{36}\.csv$#', $name);
        $this->assertStringNotContainsString('evil', $name);
        Http::assertSentCount(1);
    }
}
