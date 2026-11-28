<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = [
        'name',
    ];

    public function barbershops()
    {
        return $this->belongsToMany(Barbershop::class, 'barbershop_facilities', 'facility_id', 'barbershop_id')
            ->withTimestamps();
    }
}
