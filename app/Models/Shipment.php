<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class Shipment extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'shipments';

    protected $fillable = [
        'user_id',
        'route_id',
        'tracking_number',
        'cargo_type',
        'weight_kg',
        'dimensions',
        'description',
        'quantity',
        'total_price',
        'status',
        'pickup_date',
        'delivery_date',
        'special_handling',
        'insurance_required',
        'insurance_cost',
    ];

    protected $casts = [
        'weight_kg' => 'float',
        'total_price' => 'float',
        'insurance_cost' => 'float',
        'insurance_required' => 'boolean',
        'pickup_date' => 'datetime',
        'delivery_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function route()
    {
        return $this->belongsTo(Route::class);
    }
}
