<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarbershopPhoto extends Model
{
    protected $fillable = [
        'barbershop_id',
        'image_path',
    ];

    public function barbershop()
    {
        return $this->belongsTo(Barbershop::class, 'barbershop_id');
    }
}
