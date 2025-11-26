<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    // Fillable fields (jo mass assign ho sakte hain)
    protected $fillable = [
        'tenant_id',
        'name',
        'address',
        'city',
        'province',
        'postal_code',
        'phone_number',
        'email',
        'principal_name',
        'established_year',
        'website',
        'status', // 1 = Active, 0 = Inactive
    ];
}
