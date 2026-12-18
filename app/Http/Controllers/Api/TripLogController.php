<?php

// app/Http/Controllers/Api/TripLogController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TripLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TripLogController extends Controller
{
    // GET /api/vehicles -> Data carousel mobil + trip aktif + riwayat
    public function vehicles()
    {
        return Vehicle::with([
            'activeTrip.driver',
            'tripLogs' => fn($q) => $q->with('driver')->latest('departed_at')->limit(20)
        ])->get();
    }

    // POST /api/trips/checkout -> Mulai Perjalanan
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id'  => 'required|exists:drivers,id',
            'purpose'    => 'required|string|max:255',
            'start_km'   => 'nullable|integer|min:0',
        ]);

        return DB::transaction(function () use ($data) {
            $vehicle = Vehicle::lockForUpdate()->findOrFail($data['vehicle_id']);

            if ($vehicle->status !== 'available') {
                return response()->json(['message' => 'Mobil sedang dipakai atau servis!'], 422);
            }

            // Otomatis ambil KM terakhir mobil jika tidak dikoreksi manual
            $startKm = $data['start_km'] ?? $vehicle->current_odometer;

            $trip = TripLog::create([
                'vehicle_id'  => $vehicle->id,
                'driver_id'   => $data['driver_id'],
                'departed_at' => now(),
                'start_km'    => $startKm,
                'purpose'     => $data['purpose'],
                'status'      => 'ongoing',
            ]);

            $vehicle->update([
                'status' => 'in_use',
                'current_odometer' => $startKm,
            ]);

            return response()->json($trip->load('driver'), 201);
        });
    }

    // POST /api/trips/{trip}/checkin -> Pulang & Validasi Wajib Full
    public function checkin(Request $request, TripLog $trip)
    {
        $data = $request->validate([
            'end_km'                => 'required|integer|gte:' . $trip->start_km,
            'end_fuel_percentage'   => 'required|integer|min:0|max:100',
            'fuel_cost_idr'         => 'nullable|integer|min:0',
            'fuel_exception_reason' => 'required_if:end_fuel_percentage,<,100|nullable|string|max:255',
            'receipt_photo'         => 'nullable|image|max:4096',
        ]);

        return DB::transaction(function () use ($request, $trip, $data) {
            $receiptPath = $request->hasFile('receipt_photo')
                ? $request->file('receipt_photo')->store('receipts', 'public')
                : null;

            $distance = $data['end_km'] - $trip->start_km;
            $isCompliant = (int) $data['end_fuel_percentage'] === 100;

            $trip->update([
                'returned_at'           => now(),
                'end_km'                => $data['end_km'],
                'distance_km'           => $distance,
                'end_fuel_percentage'   => $data['end_fuel_percentage'],
                'is_full_compliant'     => $isCompliant,
                'fuel_exception_reason' => $isCompliant ? null : $data['fuel_exception_reason'],
                'fuel_cost_idr'         => $data['fuel_cost_idr'] ?? 0,
                'fuel_receipt_photo'    => $receiptPath,
                'status'                => 'completed',
            ]);

            // Update odometer & status tangki mobil
            $trip->vehicle->update([
                'status'           => 'available',
                'current_odometer' => $data['end_km'],
                'fuel_percentage'  => $data['end_fuel_percentage'],
            ]);

            return response()->json($trip->fresh(['driver', 'vehicle']));
        });
    }
}