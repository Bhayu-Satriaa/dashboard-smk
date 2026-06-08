<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['npsn', 'password', 'is_active', 'last_login_at'])]
#[Hidden(['password'])]
class AkunSekolah extends Authenticatable
{
    protected $table = 'akun_sekolah';

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
