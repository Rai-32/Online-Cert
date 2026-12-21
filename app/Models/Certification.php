<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    protected $fillable = [
        'name',
        'issuer',
        'status',
        'date_obtained',
        'expiry_date',
        'notes',
    ];

    protected $casts = [
        'date_obtained' => 'date',
        'expiry_date' => 'date',
    ];
}