<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barbershop extends Model
{
    protected $fillable = [
        'owner_id',
        'district_id',
        'name',
        'description',
        'address',
        'phone',
        'category',
        'latitude',
        'longitude',
        'verification_status',
    ];
}
