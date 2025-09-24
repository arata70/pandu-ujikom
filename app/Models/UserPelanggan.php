<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserPelanggan extends Authenticatable
{
    use HasFactory;

    protected $table = 'user_pelanggan';

    protected $fillable = [
        'username',
        'name',
        'email',
        'alamat',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}
