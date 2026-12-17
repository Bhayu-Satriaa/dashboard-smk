<?php
/** Render /login (mode operator & superadmin) lewat kernel. */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

foreach (['/login', '/login?mode=superadmin'] as $url) {
    $res = $kernel->handle(Illuminate\Http\Request::create($url, 'GET'));
    $h = (string) $res->getContent();
    printf("%-28s %s  form_action=%s  field_npsn=%d field_email=%d tabs=%d  tombol=%s\n",
        $url, $res->getStatusCode(),
        preg_match('/<form method="POST" action="([^"]+)"/', $h, $m) ? $m[1] : '-',
        substr_count($h, 'name="npsn"'), substr_count($h, 'name="email"'),
        substr_count($h, 'class="auth-tab'), preg_match('/>([^<]*Masuk[^<]*)</', $h, $b) ? trim($b[1]) : '-');
}
