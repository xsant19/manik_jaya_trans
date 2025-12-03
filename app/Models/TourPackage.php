<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourPackage extends Model {
    protected $fillable = [
        'title','description','duration','itinerary','price','photo'
    ];

    public function bookings() {
        return $this->hasMany(TourBooking::class, 'package_id');
    }
}
