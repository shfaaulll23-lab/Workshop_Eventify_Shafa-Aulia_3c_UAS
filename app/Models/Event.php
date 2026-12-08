<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Booking;

class Event extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'quota',
        'event_date',
        'location',
        'poster',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
