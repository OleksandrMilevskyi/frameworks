<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Модель "Водій" (варіант №47 — Driver).
 */
class Driver extends Model
{
    protected $table = 'drivers';

    protected $fillable = [
        'full_name',
        'license_number',
        'license_category',
        'phone',
        'birth_date',
        'hire_date',
        'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'hire_date'  => 'date',
    ];
}
