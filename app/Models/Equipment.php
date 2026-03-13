<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';
    
    protected $fillable = [
        'name',
        'serial_number',
        'status',
        'daily_rate',
    ];

    public const STATUS_OPTIONS = [
        'Available',
        'Rented',
        'Maintenance',
    ];
}
