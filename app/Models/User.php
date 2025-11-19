<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'username',
        'password',
        'role',
    ];

    // Supaya Laravel pakai 'username' untuk login
    public function getAuthIdentifierName()
    {
        return 'username';
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
