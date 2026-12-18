<?php
/**
 * Salin seluruh data MySQL -> SQLite (snapshot demo read-only untuk Vercel).
 * Jalankan: php tests/make_demo_sqlite.php
 */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$my = Illuminate\Support\Facades\DB::connection('mysql');
$sq = new PDO('sqlite:' . __DIR__ . '/../database/demo.sqlite');
$sq->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sq->exec('PRAGMA foreign_keys = OFF');

$tables = array_column($sq->query("select name from sqlite_master where type='table' and name not like 'sqlite_%'")->fetchAll(PDO::FETCH_ASSOC), 'name');
sort($tables);

$total = 0;
foreach ($tables as $t) {
    $sq->exec('DELETE FROM "' . $t . '"');
    $cols = array_column($sq->query('PRAGMA table_info("' . $t . '")')->fetchAll(PDO::FETCH_ASSOC), 'name');
    $n = 0;
    try {
        $my->table($t)->orderByRaw('1')->chunk(500, function ($rows) use ($t, $cols, $sq, &$n) {
            foreach ($rows as $row) {
                $data = array_intersect_key((array) $row, array_flip($cols));
                $names = array_keys($data);
                $sql = 'INSERT OR IGNORE INTO "' . $t . '" ("' . implode('","', $names) . '") VALUES (' . rtrim(str_repeat('?,', count($names)), ',') . ')';
                $st = $sq->prepare($sql);
                $st->execute(array_values($data));
                $n += $st->rowCount();
            }
        });
    } catch (Throwable $e) {
        printf("%-34s SKIP (%s)\n", $t, mb_substr($e->getMessage(), 0, 60));
        continue;
    }
    $total += $n;
    printf("%-34s %6d baris\n", $t, $n);
}
printf("\nTOTAL %d baris, %d tabel\n", $total, count($tables));
