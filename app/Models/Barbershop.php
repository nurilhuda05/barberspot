<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barbershop extends Model
{
    protected $table = 'barbershop';

    protected $fillable = [
        'pengelola_id',
        'kecamatan_id',
        'nama',
        'deskripsi',
        'alamat',
        'telepon',
        'kategori',
        'latitude',
        'longitude',
        'status_verifikasi',
    ];

    public function getLabelKategoriAttribute(): string
    {
        return match ($this->kategori) {
            'wanita' => 'Wanita',
            'pria' => 'Pria',
            'pria_dan_wanita' => 'Wanita dan Pria',
            default => $this->kategori ?? '-',
        };
    }

    public function pengelola()
    {
        return $this->belongsTo(User::class, 'pengelola_id');
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'fasilitas_barbershop', 'barbershop_id', 'fasilitas_id')->withTimestamps();
    }

    public function layanan()
    {
        return $this->hasMany(Layanan::class, 'barbershop_id');
    }

    public function jamOperasional()
    {
        return $this->hasMany(JamOperasional::class, 'barbershop_id');
    }

    public function foto()
    {
        return $this->hasMany(FotoBarbershop::class, 'barbershop_id');
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'barbershop_id');
    }

    public function favorit()
    {
        return $this->hasMany(Favorit::class, 'barbershop_id');
    }
}
