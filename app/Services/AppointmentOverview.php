<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\User;

class AppointmentOverview
{
    public static function forUser(User $user): array
    {
        $query = Appointment::query();

        if ($user->role === 'rider') {

            $query->where(
                'rider_id',
                $user->id
            );

        } elseif ($user->role === 'mechanic') {

            $query->where(
                'mechanic_profile_id',
                $user->mechanicProfile?->id ?? 0
            );

        } elseif ($user->role !== 'admin') {

            abort(403);

        }

        $counts = $query
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $sum = fn (array $statuses) => array_sum(
            array_map(
                fn ($status) =>
                    (int) ($counts[$status] ?? 0),
                $statuses
            )
        );

        return [

            'pending' => $sum([
                'pending',
            ]),

            'confirmed' => $sum([
                'confirmed',
            ]),

            'active' => $sum([
                'checked_in',
                'repairing',
                'awaiting_completion',
            ]),

            'completed' => $sum([
                'completed',
            ]),

            'closed' => $sum([
                'cancelled',
                'declined',
                'expired',
                'no_show',
            ]),

        ];
    }
}