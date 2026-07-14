<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    //
protected $fillable = [
    'title',
    'location',
    'price',
    'duration',
    'description',
    'image1',
    'image2',
    'itinerary'
];

protected $casts = [
    'images' => 'array'
];
}
