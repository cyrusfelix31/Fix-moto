<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VehicleArchiveController extends Controller
{
    // FM_VEHICLE_ARCHIVE_CONTROLLER

    public function index(Request $request)
    {
        abort_unless(
            $request->user()->role === 'rider',
            403
        );

        $vehicles = $request->user()
            ->vehicles()
            ->where('is_active', false)
            ->latest('updated_at')
            ->get();

        return view(
            'rider.archived-vehicles',
            compact('vehicles')
        );
    }

    public function update(Request $request, string $vehicle)
    {
        abort_unless(
            $request->user()->role === 'rider',
            403
        );

        $data = $request->validate([
            'action' => 'required|in:archive,restore',
        ]);

        $rider = $request->user();

        $result = DB::transaction(function () use (
            $rider,
            $vehicle,
            $data
        ) {

            $record = $rider->vehicles()
                ->whereKey($vehicle)
                ->lockForUpdate()
                ->firstOrFail();

            // Restore archived vehicle.

            if ($data['action'] === 'restore') {

                $record->update([
                    'is_active' => true,
                ]);

                return 'restored';
            }

            // Prevent archiving an already archived vehicle.

            if (!$record->is_active) {
                return 'archived';
            }

            // Check ongoing roadside assistance.

            $activeRequest = ServiceRequest::query()
                ->where('rider_id', $rider->id)
                ->where('vehicle_id', $record->id)
                ->whereNotIn('dispatch_status', [
                    'completed',
                    'cancelled',
                    'expired',
                    'no_mechanics',
                ])
                ->whereNotIn('service_status', [
                    'completed',
                    'cancelled',
                    'expired',
                ])
                ->exists();

            // Check ongoing appointments.

            $activeAppointment = Appointment::query()
                ->where('rider_id', $rider->id)
                ->where('vehicle_id', $record->id)
                ->whereIn('status', [
                    'pending',
                    'confirmed',
                    'checked_in',
                    'repairing',
                    'awaiting_completion',
                ])
                ->exists();

            if ($activeRequest || $activeAppointment) {
                return 'blocked';
            }

            // Archive without deleting historical records.

            $record->update([
                'is_active' => false,
            ]);

            return 'archived';

        });

        if ($result === 'blocked') {

            return redirect()
                ->route('rider.vehicles.index')
                ->with(
                    'vehicle_archive_error',
                    'This vehicle cannot be archived while it has an active service request or appointment.'
                );
        }

        if ($result === 'restored') {

            return redirect()
                ->route('rider.vehicles.archived')
                ->with(
                    'success',
                    'Vehicle restored successfully.'
                );
        }

        return redirect()
            ->route('rider.vehicles.index')
            ->with(
                'success',
                'Vehicle archived successfully.'
            );
    }
}