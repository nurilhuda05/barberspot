<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerApplication extends Model
{
    protected $fillable = [
        'user_id',
        'business_name',
        'description',
        'proof_file',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
