<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class Route extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'routes';

    protected $fillable = [
        'origin_city',
        'origin_country',
        'destination_city',
        'destination_country',
        'distance_km',
        'estimated_days',
        'base_price_per_kg',
        'is_active',
    ];

    protected $casts = [
        'distance_km' => 'float',
        'base_price_per_kg' => 'float',
        'is_active' => 'boolean',
    ];

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
