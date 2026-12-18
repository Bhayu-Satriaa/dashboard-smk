<?php

namespace App\Database;

use Illuminate\Database\MySqlConnection;

class PiiMySqlConnection extends MySqlConnection
{
    use EncryptsPii;
}
