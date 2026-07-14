<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
protected $fillable = [
    'user_id',
    'package_id',
    'travel_date',
    'persons',
    'total_price',
    'status',
    'refund_amount',
    'refund_status'
];

    public function package()
    {
        return $this->belongsTo(\App\Models\Package::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}