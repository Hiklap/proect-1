<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'login', 'password', 'full_name', 'phone', 'email',
    ];

    protected $hidden = [
        'password',
    ];
}
