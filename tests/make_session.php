<?php
// Buat sesi login untuk uji halaman tanpa mengetik password.
// Mencetak nilai cookie yang sudah dienkripsi (EncryptCookies aktif).
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$npsn = $argv[1] ?? '30403017';
$user = App\Models\AkunSekolah::where('npsn', $npsn)->firstOrFail();

$session = app('session.store');
$session->setId(Illuminate\Support\Str::random(40));
$session->start();
$session->put(Illuminate\Support\Facades\Auth::guard('web')->getName(), $user->getAuthIdentifier());
$session->put('_token', Illuminate\Support\Str::random(40));
$session->save();

$cookie = Illuminate\Support\Facades\Crypt::encrypt($session->getId(), false);

echo json_encode([
    'id' => $session->getId(),
    'cookie' => $cookie,
    'encoded' => urlencode($cookie),
], JSON_UNESCAPED_SLASHES) . PHP_EOL;
