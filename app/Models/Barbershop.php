<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barbershop extends Model
{
    protected $fillable = [
        'owner_id',
        'district_id',
        'name',
        'description',
        'address',
        'phone',
        'category',
        'latitude',
        'longitude',
        'verification_status',
    ];

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'women' => 'Wanita',
            'man' => 'Pria',
            'man and women' => 'Wanita dan Pria',
            default => $this->category ?? '-',
        };
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'barbershop_facilities', 'barbershop_id', 'facility_id')->withTimestamps();
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'barbershop_id');
    }

    public function operatingHours()
    {
        return $this->hasMany(OperatingHour::class, 'barbershop_id');
    }

    public function photos()
    {
        return $this->hasMany(BarbershopPhoto::class, 'barbershop_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'barbershop_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'barbershop_id');
    }
}
