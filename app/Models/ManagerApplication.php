<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerApplication extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'reason',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saved(function (ManagerApplication $application) {
            // Ketika status pengajuan disetujui (approved), otomatis ubah role user menjadi 'barbershop'
            if ($application->status === 'approved' && $application->user) {
                if ($application->user->role !== 'barbershop' && $application->user->role !== 'admin') {
                    $application->user->update(['role' => 'barbershop']);
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
