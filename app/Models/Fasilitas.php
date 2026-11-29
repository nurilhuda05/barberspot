<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    protected $fillable = [
        'nama',
        'ikon',
    ];

    public function barbershop()
    {
        return $this->belongsToMany(Barbershop::class, 'fasilitas_barbershop', 'fasilitas_id', 'barbershop_id')
            ->withTimestamps();
    }
}
