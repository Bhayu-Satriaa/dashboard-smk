<?php

namespace App\Database;

use App\Support\Pii;
use Closure;

trait EncryptsPii
{
    public function run($query, $bindings, Closure $callback)
    {
        if (is_array($bindings) && $bindings !== []) {
            $bindings = Pii::encryptBindings($query, $bindings);
        }

        return parent::run($query, $bindings, $callback);
    }

    public function select($query, $bindings = [], $useReadPdo = true)
    {
        $rows = parent::select($query, $bindings, $useReadPdo);

        return Pii::decryptSelect($query, $rows);
    }

    public function cursor($query, $bindings = [], $useReadPdo = true)
    {
        $cols = Pii::columnsFor($query);

        foreach (parent::cursor($query, $bindings, $useReadPdo) as $row) {
            yield $cols === [] ? $row : Pii::decryptRow($row, $cols);
        }
    }
}
