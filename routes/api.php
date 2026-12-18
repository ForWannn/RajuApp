<?php

use App\Http\Controllers\Api\TripLogController;
use App\Models\Driver;
use App\Models\TripLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/vehicles', [TripLogController::class, 'vehicles']);
Route::get('/drivers', fn() => Driver::where('is_active', true)->get());
Route::post('/trips/checkout', [TripLogController::class, 'checkout']);
Route::post('/trips/{trip}/checkin', [TripLogController::class, 'checkin']);

Route::post('/trips', function (Request $request) {
    $data = $request->validate([
        'vehicle_id' => 'required|exists:vehicles,id',
        'driver_id' => 'required|exists:drivers,id',
        'purpose' => 'required|string|max:255',
        'start_km' => 'required|integer|min:0',
        'end_km' => 'required|integer|gte:start_km',
        'fuel_cost_idr' => 'nullable|integer|min:0',
        'end_fuel_percentage' => 'nullable|integer|min:0|max:100',
    ]);

    return DB::transaction(function () use ($data) {
        $fuelPct = $data['end_fuel_percentage'] ?? 100;
        $trip = TripLog::create([
            'vehicle_id' => $data['vehicle_id'],
            'driver_id' => $data['driver_id'],
            'departed_at' => now(),
            'returned_at' => now(),
            'start_km' => $data['start_km'],
            'end_km' => $data['end_km'],
            'distance_km' => $data['end_km'] - $data['start_km'],
            'end_fuel_percentage' => $fuelPct,
            'is_full_compliant' => (int) $fuelPct === 100,
            'fuel_cost_idr' => $data['fuel_cost_idr'] ?? 0,
            'purpose' => $data['purpose'],
            'status' => 'completed',
        ]);

        $vehicle = Vehicle::find($data['vehicle_id']);
        if ($vehicle) {
            $vehicle->update([
                'current_odometer' => max($vehicle->current_odometer, $data['end_km']),
                'fuel_percentage' => $fuelPct,
                'status' => 'available',
            ]);
        }

        return response()->json($trip->load('driver'), 201);
    });
});

Route::put('/trips/{trip}', function (Request $request, TripLog $trip) {
    $data = $request->validate([
        'driver_id' => 'required|exists:drivers,id',
        'purpose' => 'required|string|max:255',
        'start_km' => 'required|integer|min:0',
        'end_km' => 'required|integer|gte:start_km',
        'fuel_cost_idr' => 'nullable|integer|min:0',
    ]);

    $trip->update([
        'driver_id' => $data['driver_id'],
        'purpose' => $data['purpose'],
        'start_km' => $data['start_km'],
        'end_km' => $data['end_km'],
        'distance_km' => $data['end_km'] - $data['start_km'],
        'fuel_cost_idr' => $data['fuel_cost_idr'] ?? 0,
    ]);

    return response()->json($trip->fresh('driver'));
});

Route::delete('/trips/{trip}', function (TripLog $trip) {
    $trip->delete();
    return response()->json(['deleted' => true]);
});