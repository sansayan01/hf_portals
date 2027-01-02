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

    /**
     * Grouped picker options. Stored values are plain strings (JSON arrays on
     * the unit), so admins can also add custom values without a code change.
     */
    public const SPECIALTY_GROUPS = [
        'Core & Emergency' => [
            'General Medicine', 'General Surgery', 'Emergency & Trauma',
            'Critical Care / ICU', 'Anaesthesiology', 'Pain Management', 'Geriatrics',
        ],
        'Heart & Chest' => [
            'Cardiology', 'Cardiothoracic Surgery', 'Pulmonology', 'Vascular Surgery',
        ],
        'Bones & Neurosciences' => [
            'Orthopaedics', 'Joint Replacement', 'Spine Surgery',
            'Neurology', 'Neurosurgery', 'Physiotherapy',
        ],
        'Mother & Child' => [
            'Maternity & Gynaecology', 'Obstetrics', 'Paediatrics',
            'Neonatology / NICU', 'Infertility & IVF',
        ],
        'Internal Medicine' => [
            'Gastroenterology', 'Nephrology', 'Dialysis', 'Urology',
            'Endocrinology', 'Rheumatology', 'Oncology', 'Radiotherapy',
            'Hematology', 'Infectious Diseases', 'Dermatology',
        ],
        'Eye, ENT & Dental' => [
            'Ophthalmology', 'ENT', 'Dentistry', 'Maxillofacial Surgery',
        ],
        'Mind & Wellness' => [
            'Psychiatry', 'Psychology & Counselling', 'De-addiction',
            'Ayurveda', 'Homeopathy', 'Dietetics & Nutrition',
        ],
        'Diagnostics' => [
            'Pathology & Lab', 'Radiology & Imaging', 'Blood Transfusion', 'Microbiology',
        ],
        'Specialised Surgery' => [
            'Plastic & Cosmetic Surgery', 'Laparoscopic Surgery', 'Bariatric Surgery',
            'Paediatric Surgery', 'Burns & Trauma', 'Transplant Surgery',
        ],
    ];

    public const FACILITY_GROUPS = [
        'Emergency & Critical Care' => [
            '24×7 Emergency', 'Ambulance', 'ICU / CCU', 'SICU / HDU', 'NICU',
            'Ventilator Support', 'Oxygen Support', 'Blood Bank', 'Dialysis Unit',
        ],
        'OT & Procedures' => [
            'Operation Theatre', 'Modular OT', 'Laparoscopic Surgery',
            'Cath Lab', 'Endoscopy', 'Dialysis Centre',
        ],
        'Diagnostics' => [
            'Diagnostic Lab', 'Pathology Lab', 'X-Ray', 'Ultrasound',
            'CT Scan', 'MRI', 'ECG / ECHO', 'Health Checkup Packages',
        ],
        'Patient Comfort' => [
            'In-house Pharmacy', 'Private Rooms', 'Deluxe Cabins', 'General Ward',
            'Maternity Ward', 'Paediatric Ward', 'Isolation Ward',
            'Attendant Accommodation', 'Canteen', 'Parking', 'Wi-Fi',
            'Lift', 'Wheelchair Access', 'ATM',
        ],
        'Care & Access' => [
            'Cashless / TPA', 'Mediclaim Support', 'Telemedicine',
            'Home Sample Collection', 'Pharmacy Delivery', 'Ambulance on Call',
            'Multilingual Staff',
        ],
    ];

    /** Flat list of all predefined specialty options. */
    public static function specialtyOptions(): array
    {
        $out = [];
        foreach (self::SPECIALTY_GROUPS as $items) {
            foreach ($items as $item) {
                $out[$item] = true;
            }
        }
        return array_keys($out);
    }

    /** Flat list of all predefined facility options. */
    public static function facilityOptions(): array
    {
        $out = [];
        foreach (self::FACILITY_GROUPS as $items) {
            foreach ($items as $item) {
                $out[$item] = true;
            }
        }
        return array_keys($out);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /** All doctors (admin side). */
    public function doctors()
    {
        return $this->hasMany(CareNetworkDoctor::class, 'care_network_unit_id')
            ->orderBy('sort_order')->orderBy('id');
    }

    /** Publicly visible doctors only. */
    public function activeDoctors()
    {
        return $this->doctors()->where('is_active', true);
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
