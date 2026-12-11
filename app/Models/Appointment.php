<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'appointments';

    protected $fillable = [
        'reference',
        'rider_id',
        'vehicle_id',
        'mechanic_profile_id',
        'mechanic_shop_member_id',
        'requested_mechanic_id',
        'services',
        'scheduled_at',
        'status',
        'notes',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
            'scheduled_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RIDER
    |--------------------------------------------------------------------------
    */

    public function rider(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'rider_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VEHICLE
    |--------------------------------------------------------------------------
    */

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(
            Vehicle::class,
            'vehicle_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MECHANIC SHOP
    |--------------------------------------------------------------------------
    */

    public function shop(): BelongsTo
    {
        return $this->belongsTo(
            MechanicProfile::class,
            'mechanic_profile_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ASSIGNED MECHANIC
    |--------------------------------------------------------------------------
    */

    public function member(): BelongsTo
    {
        return $this->belongsTo(
            MechanicShopMember::class,
            'mechanic_shop_member_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS LABEL
    |--------------------------------------------------------------------------
    */

    public function requestedMechanic(): BelongsTo
    {
        return $this->belongsTo(MechanicShopMember::class, 'requested_mechanic_id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {

            'pending' => 'Pending Confirmation',

            'confirmed' => 'Confirmed',

            'checked_in' => 'Checked In',

            'repairing' => 'Repair in Progress',

            'awaiting_completion' => 'Awaiting Completion',

            'completed' => 'Completed',

            'declined' => 'Declined',

            'cancelled' => 'Cancelled',

            'expired' => 'Expired',

            'no_show' => 'No Show',

            default => ucfirst(
                str_replace('_', ' ', $this->status)
            ),

        };
    }
}
