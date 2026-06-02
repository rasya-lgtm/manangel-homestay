<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'price',
        'image',
        'description',
        'rating',
        'capacity',
        'bed_type',
        'view',
        'size',
        'amenities',
    ];

    protected $casts = [
        'amenities' => 'array',
        'price' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    public function bookings(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
