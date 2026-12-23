<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = [
        'name',
        'code',
        'governorate',
        'city',
        'area',
        'street',
        'building_number',
        'floor_number',
        'landmark',
        'phone_number',
        'is_active',
    ];
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * A branch has many users
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
