<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'name',
        'phone',
        'email',
        'mode',
        'origin',
        'destination',
        'cargo_type',
        'cargo_ready_by',
        'pieces',
        'weight',
        'dangerous_goods',
        'cargo_aircraft_only',
        'screened_cargo',
    ];

    protected $casts = [
        'cargo_ready_by' => 'date',
        'dangerous_goods' => 'boolean',
        'cargo_aircraft_only' => 'boolean',
        'screened_cargo' => 'boolean',
    ];
}
