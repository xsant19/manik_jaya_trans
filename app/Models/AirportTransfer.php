<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AirportTransfer extends Model {
    protected $fillable = ['route_name','price'];

    public function bookings() {
        return $this->hasMany(TransferBooking::class, 'transfer_id');
    }
}
