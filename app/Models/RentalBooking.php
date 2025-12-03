<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalBooking extends Model {
    protected $fillable = [
        'user_id','vehicle_id','driver_id',
        'date','start_time','duration_type',
        'pickup_location','notes',
        'total_price','payment_status','booking_status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function vehicle() {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver() {
        return $this->belongsTo(Driver::class);
    }
}
