<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanPengelola extends Model
{
    protected $table = 'pengajuan_pengelola';

    protected $fillable = [
        'user_id',
        'nama',
        'telepon',
        'alasan',
        'status',
        'alasan_penolakan',
        'ditinjau_oleh',
        'ditinjau_pada',
    ];

    protected $casts = [
        'ditinjau_pada' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saved(function (PengajuanPengelola $pengajuan) {
            // Ketika status pengajuan disetujui, otomatis ubah role user menjadi 'barbershop'
            if ($pengajuan->status === 'disetujui' && $pengajuan->user) {
                if ($pengajuan->user->role !== 'barbershop' && $pengajuan->user->role !== 'admin') {
                    $pengajuan->user->update(['role' => 'barbershop']);
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function peninjau()
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh');
    }
}
