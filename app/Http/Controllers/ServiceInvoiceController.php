<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ServiceRequest;
use App\Services\ShopServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ServiceInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        // FM_PAYMENT_ADMIN_RESTRICTED

        abort_unless(
            in_array($user->role, ['rider', 'mechanic'], true),
            403
        );


        $query = DB::table('service_invoices')
            ->latest('id');

        $completedServices = collect();

        if ($user->role === 'rider') {

            $query->where('rider_id', $user->id);

        } elseif ($user->role === 'mechanic') {

            $query->where('shop_owner_id', $user->id);

            $shop = $user->mechanicProfile;

            if ($shop && $shop->is_verified) {

                $requests = ServiceRequest::query()
                    ->where('mechanic_id', $user->id)
                    ->where('service_status', 'completed')
                    ->whereNotIn('id', DB::table('service_invoices')
                        ->where('source_type', 'request')
                        ->select('source_id'))
                    ->with(['rider', 'vehicle'])
                    ->latest()
                    ->get()
                    ->map(fn ($record) => [
                        'value' => 'request:' . $record->id,
                        'label' => 'Request Help - '
                            . $record->reference . ' - '
                            . ($record->rider?->name ?? 'Rider') . ' - '
                            . $this->vehicleName($record->vehicle),
                    ]);

                $appointments = Appointment::query()
                    ->where('mechanic_profile_id', $shop->id)
                    ->where('status', 'completed')
                    ->whereNotIn('id', DB::table('service_invoices')
                        ->where('source_type', 'appointment')
                        ->select('source_id'))
                    ->with(['rider', 'vehicle'])
                    ->latest()
                    ->get()
                    ->map(fn ($record) => [
                        'value' => 'appointment:' . $record->id,
                        'label' => 'Appointment - '
                            . $record->reference . ' - '
                            . ($record->rider?->name ?? 'Rider') . ' - '
                            . $this->vehicleName($record->vehicle),
                    ]);

                $completedServices = $requests
                    ->concat($appointments)
                    ->values();
            }

        } elseif ($user->role !== 'admin') {

            abort(403);

        }

        $invoices = $query
            ->paginate(15)
            ->withQueryString();

        return view('invoices.index', [
            'role' => $user->role,
            'invoices' => $invoices,
            'completedServices' => $completedServices,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        abort_unless($user->role === 'mechanic', 403);

        $shop = $user->mechanicProfile;

        abort_unless($shop && $shop->is_verified, 403);

        $data = $request->validate([

            'source' => [
                'required',
                'regex:/^(request|appointment):[1-9][0-9]*$/',
            ],

            'labor' => [
                'required',
                'regex:/^\d{1,6}(\.\d{1,2})?$/',
            ],

            'parts' => [
                'required',
                'regex:/^\d{1,6}(\.\d{1,2})?$/',
            ],

            'other' => [
                'required',
                'regex:/^\d{1,6}(\.\d{1,2})?$/',
            ],

            'notes' => ['nullable', 'string', 'max:2000'],

        ]);

        [$type, $id] = explode(':', $data['source'], 2);

        $invoiceId = DB::transaction(function () use (
            $user, $shop, $type, $id, $data
        ) {

            if ($type === 'request') {

                $record = ServiceRequest::query()
                    ->where('mechanic_id', $user->id)
                    ->where('service_status', 'completed')
                    ->whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

            } else {

                $record = Appointment::query()
                    ->where('mechanic_profile_id', $shop->id)
                    ->where('status', 'completed')
                    ->whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

            }

            $existing = DB::table('service_invoices')
                ->where('source_type', $type)
                ->where('source_id', $id)
                ->exists();

            if ($existing) {

                throw ValidationException::withMessages([
                    'source' =>
                        'An invoice has already been issued for this service.',
                ]);
            }

            $services = ShopServiceCatalog::normalize(
                $record->services
                ?: [$record->issue_category ?? '']
            );

            $labels = array_map(
                fn ($service) =>
                    ShopServiceCatalog::label($service),
                $services
            );

            $labor = $this->toCents($data['labor']);
            $parts = $this->toCents($data['parts']);
            $other = $this->toCents($data['other']);

            return DB::table('service_invoices')->insertGetId([

                'source_type' => $type,
                'source_id' => $record->id,

                'rider_id' => $record->rider_id,
                'shop_owner_id' => $user->id,

                'service_reference' =>
                    $record->reference,

                'rider_name' =>
                    $record->rider?->name ?? 'Rider',

                'shop_name' =>
                    $shop->shop_name,

                'shop_address' =>
                    $shop->service_address,

                'vehicle_name' =>
                    $this->vehicleName($record->vehicle),

                'services' =>
                    implode(', ', $labels) ?: 'Vehicle service',

                'labor_cents' => $labor,
                'parts_cents' => $parts,
                'other_cents' => $other,

                'total_cents' =>
                    $labor + $parts + $other,

                'notes' => $data['notes'] ?? null,

                'created_at' => now(),
                'updated_at' => now(),

            ]);

        });

        return redirect()
            ->route('mechanic.invoices.show', $invoiceId)
            ->with('success', 'Invoice issued successfully.');
    }

    public function show(Request $request, int $invoice)
    {
        $user = $request->user();
        // FM_PAYMENT_ADMIN_RESTRICTED

        abort_unless(
            in_array($user->role, ['rider', 'mechanic'], true),
            403
        );


        $query = DB::table('service_invoices')
            ->where('id', $invoice);

        if ($user->role === 'rider') {

            $query->where('rider_id', $user->id);

        } elseif ($user->role === 'mechanic') {

            $query->where('shop_owner_id', $user->id);

        } elseif ($user->role !== 'admin') {

            abort(403);

        }

        $record = $query->first();

        abort_unless($record, 404);

        return view('invoices.show', [
            'invoice' => $record,
            'role' => $user->role,
        ]);
    }

    private function vehicleName($vehicle): string
    {
        if (!$vehicle) {
            return 'Vehicle not recorded';
        }

        return trim(
            $vehicle->brand . ' '
            . $vehicle->model . ' '
            . $vehicle->year
            . ($vehicle->plate_number
                ? ' - ' . $vehicle->plate_number
                : '')
        );
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(
            explode('.', $amount, 2),
            2,
            ''
        );

        return ((int) $whole * 100)
            + (int) str_pad($fraction, 2, '0');
    }
}