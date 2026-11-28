<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $fillable = [
        'name',
    ];

    public function barbershops()
    {
        return $this->hasMany(Barbershop::class, 'district_id');
    }
}
