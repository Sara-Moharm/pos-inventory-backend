<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone_number',
        'governorate',
        'city',
        'area',
        'street',
        'building_number',
        'floor_number',
        'apartment_number',
        'landmark',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
