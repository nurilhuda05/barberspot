<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JamOperasional extends Model
{
    protected $table = 'jam_operasional';

    protected $fillable = [
        'barbershop_id',
        'hari',
        'jam_buka',
        'jam_tutup',
        'libur',
    ];

    protected $casts = [
        'libur' => 'boolean',
        'hari' => 'integer',
    ];

    public function barbershop()
    {
        return $this->belongsTo(Barbershop::class, 'barbershop_id');
    }
}
