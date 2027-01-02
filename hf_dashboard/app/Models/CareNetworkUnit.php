<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CareNetworkUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'district',
        'area',
        'address',
        'phone',
        'phone_alt',
        'whatsapp',
        'show_phone',
        'image_path',
        'logo_path',
        'description',
        'specialties',
        'facilities',
        'timings',
        'is_emergency_24x7',
        'benefits',
        'concession',
        'website',
        'maps_url',
        'latitude',
        'longitude',
        'empanelled_since',
        'is_featured',
        'is_active',
        'sort_order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'show_phone' => 'boolean',
        'specialties' => 'array',
        'facilities' => 'array',
        'is_emergency_24x7' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
        'empanelled_since' => 'date:Y-m-d',
    ];

    public const TYPE_LABELS = [
        'hospital' => 'Hospital',
        'nursing_home' => 'Nursing Home',
        'diagnostic' => 'Diagnostic Centre',
        'pharmacy' => 'Pharmacy',
    ];

    public const SPECIALTY_OPTIONS = [
        'General Medicine', 'Cardiology', 'Orthopaedics', 'Maternity & Gynaecology',
        'Paediatrics', 'Neurology', 'Dialysis', 'Oncology', 'Ophthalmology',
        'ENT', 'Dermatology', 'Psychiatry', 'Emergency & Trauma', 'ICU / CCU',
        'Operation Theatre', 'Pathology & Lab', 'Physiotherapy', 'Ayurveda',
    ];

    public const FACILITY_OPTIONS = [
        '24×7 Emergency', 'Ambulance', 'ICU / CCU', 'Operation Theatre',
        'In-house Pharmacy', 'Diagnostic Lab', 'Blood Bank', 'Parking',
        'Wheelchair Access', 'Private Rooms', 'Maternity Ward', 'Canteen',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->type] ?? $this->type;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path ? asset('storage/' . $this->logo_path) : null;
    }

    /** Stable, SEO-friendly slug — works for new units without a site rebuild. */
    public function getSlugAttribute(): string
    {
        return (Str::slug($this->name) ?: 'care-unit') . '-' . $this->id;
    }

    public function getMapsUrlAttribute($value): ?string
    {
        if ($value) {
            return $value;
        }
        $parts = array_filter([$this->name, $this->address, $this->area, $this->district]);
        return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(implode(', ', $parts));
    }
}
