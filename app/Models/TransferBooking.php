<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferBooking extends Model {
    protected $fillable = [
        'user_id','transfer_id','date','time',
        'pickup_location','total_price','status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function route() {
        return $this->belongsTo(AirportTransfer::class, 'transfer_id');
    }
}
