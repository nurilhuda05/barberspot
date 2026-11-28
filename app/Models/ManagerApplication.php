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
}
