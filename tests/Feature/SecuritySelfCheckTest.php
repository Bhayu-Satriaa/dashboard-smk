<?php

namespace Tests\Feature;

use App\Models\AkunSekolah;
use App\Services\VercelBlobService;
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
