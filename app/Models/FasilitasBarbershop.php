<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FasilitasBarbershop extends Model
{
    protected $table = 'fasilitas_barbershop';

    protected $fillable = [
        'barbershop_id',
        'fasilitas_id',
    ];
}
