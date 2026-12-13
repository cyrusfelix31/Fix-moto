<?php

namespace App\Models;

use App\Services\ShopServiceCatalog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MechanicShopMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_active',
        'profile_picture',
        'phone',
        'specialization',
        'years_of_experience',
    ];

    protected $hidden = [
        'profile_picture',
        'phone',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_away_for_dispatch' => 'boolean',
            'appointment_days' => 'array',
            'appointment_slots' => 'array',
            'years_of_experience' => 'integer',
        ];
    }

    public function mechanicProfile(): BelongsTo
    {
        return $this->belongsTo(
            MechanicProfile::class
        );
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(
            ServiceRequest::class,
            'mechanic_shop_member_id'
        );
    }

    // GET ALL SELECTED SPECIALIZATIONS

    public function specializationList(): array
    {
        $value = $this->attributes['specialization']
            ?? null;

        if (!$value) {
            return [];
        }

        $decoded = json_decode($value, true);

        if (is_array($decoded)) {
            return ShopServiceCatalog::normalize(
                $decoded
            );
        }

        // SUPPORT EXISTING SPECIALIZATION RECORDS

        return ShopServiceCatalog::normalize(
            array_map(
                'trim',
                explode(',', $value)
            )
        );
    }

    // DISPLAY SPECIALIZATIONS AS READABLE TEXT

    public function getSpecializationAttribute(
        $value
    ): ?string {

        $services = $this->specializationList();

        if (empty($services)) {
            return null;
        }

        return implode(
            ', ',
            array_map(
                fn ($service) =>
                    ShopServiceCatalog::label($service),
                $services
            )
        );
    }
}
