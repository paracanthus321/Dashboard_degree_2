<?php
// app/Models/WaterQualityData.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaterQualityData extends Model
{
    use HasFactory;

    protected $table = 'water_quality_data';
    
    protected $fillable = [
        'ph',
        'turbidity',
        'temperature',
        'dissolved_oxygen',
        'depth',
        'conductivity',
        'tds',
        'salinity',
        'battery_level',
        'distance_from_base',
        'water_pressure',
        'drone_status',
        'gps_coordinates'
    ];

    protected $casts = [
        'gps_coordinates' => 'array',
        'ph' => 'decimal:2',
        'turbidity' => 'decimal:2',
        'temperature' => 'decimal:2',
        'dissolved_oxygen' => 'decimal:2',
        'depth' => 'decimal:2',
        'conductivity' => 'decimal:2',
        'tds' => 'decimal:2',
        'salinity' => 'decimal:2',
        'battery_level' => 'decimal:2',
        'distance_from_base' => 'decimal:2',
        'water_pressure' => 'decimal:2'
    ];
}