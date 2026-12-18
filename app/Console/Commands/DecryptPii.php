<?php

namespace App\Console\Commands;

use App\Support\Pii;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DecryptPii extends Command
{
    protected $signature = 'bkk:decrypt-pii {--dry-run : Hitung saja tanpa mengubah data}';

    protected $description = 'Dekripsi kolom PII yang terenkripsi kembali ke plaintext (kebalikan bkk:encrypt-pii)';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $conn = DB::connection();
        $pdo = $conn->getPdo();
        $q = $conn->getDriverName() === 'mysql' ? '`' : '"';

        foreach (Pii::TABLES as $table => $cols) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            $ada = Schema::getColumnListing($table);
            $cols = array_values(array_intersect($cols, $ada));

            foreach ($cols as $col) {
                $sql = "select id as _id, {$q}{$col}{$q} as v from {$q}{$table}{$q} where {$q}{$col}{$q} is not null";
                $stmt = $pdo->query($sql);
                $todo = [];
                while ($r = $stmt->fetch(\PDO::FETCH_OBJ)) {
                    if (Pii::isEncrypted($r->v)) {
                        $todo[] = $r;
                    }
                }

                if ($todo === []) {
                    continue;
                }

                if ($dry) {
                    $this->line("{$table}.{$col}: " . count($todo) . ' terenkripsi');
                    continue;
                }

                $upd = $pdo->prepare("update {$q}{$table}{$q} set {$q}{$col}{$q} = ? where id = ?");
                $pdo->beginTransaction();
                try {
                    foreach ($todo as $i => $r) {
                        $plain = Pii::decryptValue($r->v);
                        if (Pii::isEncrypted($plain)) {
                            continue; // gagal dekripsi: biarkan
                        }
                        $upd->execute([$plain, $r->_id]);
                        if (($i + 1) % 500 === 0) {
                            $pdo->commit();
                            $pdo->beginTransaction();
                        }
                    }
                    $pdo->commit();
                } catch (\Throwable $e) {
                    $pdo->rollBack();
                    $this->error("{$table}.{$col}: " . $e->getMessage());

                    return self::FAILURE;
                }
                $this->line("{$table}.{$col}: " . count($todo) . ' didekripsi');
            }
        }

        $this->info($dry ? 'Dry-run selesai.' : 'Selesai. Kolom PII kembali plaintext.');

        return self::SUCCESS;
    }
}
