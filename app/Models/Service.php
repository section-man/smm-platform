<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
        'price_per_unit',
        'min_quantity',
        'max_quantity',
        'is_active',
    ];

    protected $casts = [
        'price_per_unit' => 'decimal:4',
        'is_active' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}