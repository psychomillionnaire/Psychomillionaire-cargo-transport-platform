<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class Pricing extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'pricing';

    protected $fillable = [
        'cargo_type',
        'min_weight',
        'max_weight',
        'price_per_kg',
        'minimum_charge',
        'surcharge_percentage',
        'description',
    ];

    protected $casts = [
        'min_weight' => 'float',
        'max_weight' => 'float',
        'price_per_kg' => 'float',
        'minimum_charge' => 'float',
        'surcharge_percentage' => 'float',
    ];
}
