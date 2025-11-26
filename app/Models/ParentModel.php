<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
toobaashar13
class SuperAdmin extends Authenticatable
{
    use HasRoles, Notifiable, HasFactory;

    protected $guard_name = 'parent';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];
}
