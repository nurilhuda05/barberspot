<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    protected $table = 'kecamatan';

    protected $fillable = [
        'nama',
    ];

    public function barbershop()
    {
        return $this->hasMany(Barbershop::class, 'kecamatan_id');
    }
}
