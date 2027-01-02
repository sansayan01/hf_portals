<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareNetworkDoctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'care_network_unit_id',
        'name',
        'specialty',
        'qualification',
        'designation',
        'opd_timings',
        'reg_no',
        'phone',
        'photo_path',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function unit()
    {
        return $this->belongsTo(CareNetworkUnit::class, 'care_network_unit_id');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo_path ? asset('storage/' . $this->photo_path) : null;
    }
}
