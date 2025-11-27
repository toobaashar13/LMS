<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // if teachers log in
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'school_id',
        'first_name',
        'last_name',
        'cnic_number',
        'email',
        'phone_number',
        'address',
        'city',
        'province',
        'postal_code',
        'status'
    ];

    protected $guard_name = 'teacher'; // only if you use Spatie roles

     /**
     * Relationship to School
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Full name accessor
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
