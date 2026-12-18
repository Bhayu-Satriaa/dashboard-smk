<?php

namespace App\Database;

use Illuminate\Database\SQLiteConnection;

class PiiSqliteConnection extends SQLiteConnection
{
    use EncryptsPii;
}
