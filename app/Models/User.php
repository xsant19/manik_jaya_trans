<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable {
    use HasFactory;

    protected $fillable = ['name','email','password','role'];

    public function rentals() {
        return $this->hasMany(RentalBooking::class);
    }

    public function tourBookings() {
        return $this->hasMany(TourBooking::class);
    }

    public function transferBookings() {
        return $this->hasMany(TransferBooking::class);
    }
}
