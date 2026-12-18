<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ServiceRequest;
use App\Services\ShopServiceCatalog;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleHistoryController extends Controller
{
    public function show(
        Request $request,
        string $vehicle
    ): View {

        $rider = $request->user();

        abort_unless(
            $rider->role === 'rider',
            403
        );

        // Only allow the rider to access their own vehicle.

        $vehicle = $rider->vehicles()
            ->whereKey($vehicle)
            ->firstOrFail();

        // Validate filters.

        $filters = $request->validate([
            'type' => 'nullable|in:all,roadside,appointment',

            'status' => 'nullable|in:all,completed,pending,cancelled,other',
        ]);

        $type = $filters['type'] ?? 'all';

        $status = $filters['status'] ?? 'all';

        $records = collect();

        // ==========================================
        // GET REQUEST HELP HISTORY
        // ==========================================

        $requests = ServiceRequest::query()

            ->where('rider_id', $rider->id)

            ->where('vehicle_id', $vehicle->id)

            ->with([
                'mechanic.mechanicProfile',
                'assignedMechanicMember',
            ])

            ->get();

        foreach ($requests as $job) {

            $state = $job->service_status ?? 'pending';

            $dispatch = $job->dispatch_status ?? 'pending';

            if (
                $state === 'cancelled' ||
                $dispatch === 'cancelled'
            ) {

                $state = 'cancelled';

                $label = 'Cancelled';

            } elseif (
                $state === 'completed' ||
                $dispatch === 'completed'
            ) {

                $state = 'completed';

                $label = 'Completed';

            } elseif (
                $state === 'expired' ||
                $dispatch === 'expired' ||
                (
                    !$job->mechanic_id &&
                    $state === 'pending' &&
                    $job->expires_at?->isPast()
                )
            ) {

                $state = 'expired';

                $label = 'Expired';

            } elseif (
                $dispatch === 'no_mechanics'
            ) {

                $state = 'no_mechanics';

                $label = 'No mechanic available';

            } elseif (
                $state === 'pending' &&
                $dispatch === 'offered'
            ) {

                $label = 'Waiting for shop confirmation';

            } elseif (
                $state === 'pending' &&
                in_array(
                    $dispatch,
                    ['accepted', 'assigned'],
                    true
                )
            ) {

                $label = 'Accepted';

            } else {

                $label = $job->serviceStatusLabel();

            }

            $records->push([

                'type' => 'roadside',

                'type_label' => 'Request Help',

                'reference' => $job->reference,

                'services' => $this->labels(
                    $job->services ?: [$job->issue_category]
                ),

                'shop' =>
                    $job->mechanic?->mechanicProfile?->shop_name
                    ?? 'Not assigned',

                'member' =>
                    $job->assignedMechanicMember?->name
                    ?? 'Not assigned',

                'date' =>
                    $job->created_at
                    ?->timezone('Asia/Manila')
                    ->format('M d, Y h:i A'),

                'scheduled' => null,

                'sort' =>
                    $job->created_at?->timestamp ?? 0,

                'status' => $label,

                'group' => $this->group($state),

                'url' => route(
                    'rider.requests.show',
                    $job->id
                ),

            ]);
        }

        // ==========================================
        // GET APPOINTMENT HISTORY
        // ==========================================

        $appointments = Appointment::query()

            ->where('rider_id', $rider->id)

            ->where('vehicle_id', $vehicle->id)

            ->with([
                'shop',
                'member',
            ])

            ->get();

        foreach ($appointments as $a) {

            $records->push([

                'type' => 'appointment',

                'type_label' => 'Appointment',

                'reference' => $a->reference,

                'services' => $this->labels(
                    $a->services
                ),

                'shop' =>
                    $a->shop?->shop_name
                    ?? 'Not assigned',

                'member' =>
                    $a->member?->name
                    ?? 'Not assigned',

                'date' =>
                    $a->created_at
                    ?->timezone('Asia/Manila')
                    ->format('M d, Y h:i A'),

                'scheduled' =>
                    $a->getRawOriginal('scheduled_at')
                        ? CarbonImmutable::parse(
                            $a->getRawOriginal('scheduled_at'),
                            'Asia/Manila'
                        )->format('M d, Y h:i A')
                        : null,

                'sort' =>
                    $a->created_at?->timestamp ?? 0,

                'status' => $a->statusLabel(),

                'group' => $this->group(
                    $a->status
                ),

                'url' => null,

            ]);
        }

        // ==========================================
        // VEHICLE SERVICE TOTALS
        // ==========================================

        $total = $records->count();

        $completed = $records
            ->where('group', 'completed')
            ->count();

        $roadsideCount = $records
            ->where('type', 'roadside')
            ->count();

        $appointmentCount = $records
            ->where('type', 'appointment')
            ->count();

        // ==========================================
        // APPLY FILTERS
        // ==========================================

        $history = $records->filter(
            fn ($r) =>

                (
                    $type === 'all' ||
                    $r['type'] === $type
                )

                &&

                (
                    $status === 'all' ||
                    $r['group'] === $status
                )

        )
        ->sortByDesc('sort')
        ->values();

        
        // FM_VEHICLE_PROBLEMS

        $vehicleProblems = collect();

        $addProblems = function ($services) use ($vehicleProblems) {

            foreach (
                ShopServiceCatalog::normalize($services)
                as $problem
            ) {

                $key = mb_strtolower(trim($problem));

                $label = match ($key) {

                    'flat tire' => 'Flat Tire',

                    'battery problem' => 'Battery Problem',

                    'brake problem' => 'Brake Problem',

                    'chain problem' => 'Chain Problem',

                    'electrical problem' => 'Electrical Problem',

                    'engine problem' => 'Engine Problem',

                    default => $problem,

                };

                $vehicleProblems->put($key, $label);
            }
        };

        // Problems recorded through Request Help.

        foreach ($requests as $job) {

            $services = ShopServiceCatalog::normalize(
                $job->services
            );

            $addProblems(
                $services ?: [$job->issue_category]
            );
        }

        // Services recorded through Appointments.

        foreach ($appointments as $appointment) {

            $addProblems($appointment->services);

        }

        // Remove duplicates and sort alphabetically.

        $vehicleProblems = $vehicleProblems

            ->sort(SORT_NATURAL | SORT_FLAG_CASE)

            ->values();

return view(
            'rider.vehicle-history',
            compact(
                'vehicle',
                'history',
                'vehicleProblems',
                'total',
                'completed',
                'roadsideCount',
                'appointmentCount',
                'type',
                'status'
            )
        );
    }

    // FORMAT SERVICE NAMES

    private function labels(
        mixed $services
    ): string {

        $names = array_map(

            fn ($s) =>
                ShopServiceCatalog::label($s),

            ShopServiceCatalog::normalize(
                $services
            )

        );

        return implode(', ', $names)
            ?: 'Service not recorded';
    }

    // GROUP SERVICE STATUSES

    private function group(
        ?string $state
    ): string {

        return match ($state) {

            'completed' => 'completed',

            'cancelled' => 'cancelled',

            'expired',
            'declined',
            'no_show',
            'no_mechanics' => 'other',

            default => 'pending',

        };
    }
}