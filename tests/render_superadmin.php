<?php
/**
 * Render halaman super admin lewat kernel (tanpa HTTP login).
 * Pakai: php tests/render_superadmin.php [halaman]
 */
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$admin = Illuminate\Support\Facades\DB::table('super_admins')->first();
Illuminate\Support\Facades\Auth::guard('super_admin')->loginUsingId($admin->id);

$pages = $argv[1] ?? 'super-admin/dashboard';
$dir = __DIR__ . '/../storage/app/private/render';
@mkdir($dir, 0777, true);

foreach (explode(',', $pages) as $page) {
    $page = trim($page);
    $request = Illuminate\Http\Request::create('/' . $page, 'GET');
    $response = $kernel->handle($request);
    $html = (string) $response->getContent();
    $name = str_replace(['/', '{', '}', '?', '=', '&'], ['_', '', '', '_', '-', '_'], $page);
    file_put_contents("{$dir}/{$name}.html", $html);
    $title = preg_match('/<title>(.*?)<\/title>/s', $html, $m) ? trim($m[1]) : '';
    printf("%-26s %s  title=%s  bytes=%d  tr=%d\n", $page, $response->getStatusCode(), $title, strlen($html), substr_count($html, '<tr'));
}
