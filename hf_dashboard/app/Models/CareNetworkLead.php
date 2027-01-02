<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareNetworkLead extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospital_name',
        'contact_person',
        'phone',
        'email',
        'type',
        'district',
        'area',
        'message',
        'status',
        'converted_unit_id',
        'ip_address',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public const STATUS_LABELS = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'converted' => 'Empanelled',
        'rejected' => 'Closed',
    ];

    public function convertedUnit()
    {
        return $this->belongsTo(CareNetworkUnit::class, 'converted_unit_id');
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }
}
