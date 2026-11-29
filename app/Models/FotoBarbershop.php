<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoBarbershop extends Model
{
    protected $table = 'foto_barbershop';

    protected $fillable = [
        'barbershop_id',
        'path_foto',
        'keterangan',
    ];

    public function barbershop()
    {
        return $this->belongsTo(Barbershop::class, 'barbershop_id');
    }
}
