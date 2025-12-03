<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourBooking extends Model {
    protected $fillable = [
        'user_id','package_id','date','total_price','status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function package() {
        return $this->belongsTo(TourPackage::class, 'package_id');
    }
}
