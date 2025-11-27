<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Super_admin extends Authenticatable
{
    use HasRoles, Notifiable, HasFactory;

    protected $guard_name = 'super_admin';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

     protected $hidden = [
        'password',
    ];
}
