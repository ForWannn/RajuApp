<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\TripLog;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class FleetLogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master Driver sesuai buku logbook manual
        $drivers = collect([
            'Aipat',
            'Aji',
            'Andri',
            'Agus',
            'Genta',
            'Bayu',
            'Ondong',
            'Ichwan',
        ])->mapWithKeys(fn($name) => [
            $name => Driver::create([
                'name' => $name,
                'pin' => '123456',
                'is_active' => true,
            ]),
        ]);

        // 2. Ke-5 Unit Mobil Kantor (sesuai aset gambar di folder assets/cars/)
        $carryBlack = Vehicle::create([
            'name' => 'Suzuki Carry Black',
            'plate_number' => 'BG 8113 OW',
            'image_url' => 'carry-black',
            'current_odometer' => 53475,
            'last_oil_change_km' => 51384, // Catatan baris 1: Ganti Oli Dealer Suzuki Km 7
            'oil_interval_km' => 5000,
            'fuel_percentage' => 100,
            'status' => 'available',
        ]);

        $carrySilver = Vehicle::create([
            'name' => 'Suzuki Carry Silver',
            'plate_number' => 'BG 8365 NA',
            'image_url' => 'carry-silver',
            'current_odometer' => 42190,
            'last_oil_change_km' => 39500,
            'oil_interval_km' => 5000,
            'fuel_percentage' => 100,
            'status' => 'available',
        ]);

        $granMax = Vehicle::create([
            'name' => 'Granmax Pick Up',
            'plate_number' => 'BG 8190 ZG',
            'image_url' => 'granmax',
            'current_odometer' => 64820,
            'last_oil_change_km' => 61000,
            'oil_interval_km' => 5000,
            'fuel_percentage' => 100,
            'status' => 'available',
        ]);

        $minibus = Vehicle::create([
            'name' => 'Minibus',
            'plate_number' => 'BG 1419 UG',
            'image_url' => 'minibus',
            'current_odometer' => 81540,
            'last_oil_change_km' => 77200,
            'oil_interval_km' => 5000,
            'fuel_percentage' => 100,
            'status' => 'available',
        ]);

        $xl7 = Vehicle::create([
            'name' => 'Suzuki XL7',
            'plate_number' => 'BG 1366 RI',
            'image_url' => 'xl7',
            'current_odometer' => 31450,
            'last_oil_change_km' => 28000,
            'oil_interval_km' => 5000,
            'fuel_percentage' => 100,
            'status' => 'available',
        ]);

        // 3. Data Riwayat Perjalanan Asli dari Buku Catatan (Suzuki Carry Black)
        $carryLogs = [
            ['driver' => 'Aipat',  'dep' => '2026-09-15 08:00:00', 'ret' => '2026-09-15 16:30:00', 'start' => 51384, 'end' => 51384, 'cost' => 0,      'purpose' => 'Ganti Oli Dealer Suzuki Km 7'],
            ['driver' => 'Bayu',   'dep' => '2026-09-18 09:00:00', 'ret' => '2026-09-19 17:00:00', 'start' => 51384, 'end' => 51391, 'cost' => 0,      'purpose' => 'Honda Kambang Iwak'],
            ['driver' => 'Aji',    'dep' => '2026-09-20 08:30:00', 'ret' => '2026-09-20 18:00:00', 'start' => 51391, 'end' => 51407, 'cost' => 46000,  'purpose' => 'Loading Pameran Mall'],
            ['driver' => 'Aipat',  'dep' => '2026-09-21 09:00:00', 'ret' => '2026-09-21 17:30:00', 'start' => 51422, 'end' => 51436, 'cost' => 15000,  'purpose' => 'Logistik Smartfren Run'],
            ['driver' => 'Andi',   'dep' => '2026-09-21 10:00:00', 'ret' => '2026-09-27 19:00:00', 'start' => 51436, 'end' => 51628, 'cost' => 269700, 'purpose' => 'Unloading Pameran Picon'],
            ['driver' => 'Aji',    'dep' => '2026-10-22 08:15:00', 'ret' => '2026-10-22 17:45:00', 'start' => 51880, 'end' => 51909, 'cost' => 37000,  'purpose' => 'Loading Pameran Mall OPI'],
            ['driver' => 'Andri',  'dep' => '2026-11-30 09:00:00', 'ret' => '2026-11-30 18:00:00', 'start' => 53142, 'end' => 53156, 'cost' => 20000,  'purpose' => 'Loading Pameran Mall'],
            ['driver' => 'Aji',    'dep' => '2026-12-02 08:30:00', 'ret' => '2026-12-03 16:00:00', 'start' => 53156, 'end' => 53260, 'cost' => 94000,  'purpose' => 'Belanja Lotte Mart'],
            ['driver' => 'Andri',  'dep' => '2026-12-06 09:00:00', 'ret' => '2026-12-07 17:00:00', 'start' => 53260, 'end' => 53447, 'cost' => 102580, 'purpose' => 'Pribadi'],
            ['driver' => 'Aji',    'dep' => '2026-12-13 08:30:00', 'ret' => '2026-12-13 17:15:00', 'start' => 53447, 'end' => 53475, 'cost' => 51030,  'purpose' => 'Dulmuluk & Roadshow K1'],
        ];

        foreach ($carryLogs as $log) {
            $driver = $drivers[$log['driver']] ?? $drivers['Aji'];
            TripLog::create([
                'vehicle_id' => $carryBlack->id,
                'driver_id' => $driver->id,
                'departed_at' => $log['dep'],
                'returned_at' => $log['ret'],
                'start_km' => $log['start'],
                'end_km' => $log['end'],
                'distance_km' => $log['end'] - $log['start'],
                'end_fuel_percentage' => 100,
                'is_full_compliant' => true,
                'fuel_cost_idr' => $log['cost'],
                'purpose' => $log['purpose'],
                'status' => 'completed',
            ]);
        }

        // 4. Contoh riwayat awal untuk unit lainnya agar tidak kosong saat digeser
        TripLog::create([
            'vehicle_id' => $carrySilver->id,
            'driver_id' => $drivers['Aipat']->id,
            'departed_at' => '2026-12-12 08:00:00',
            'returned_at' => '2026-12-12 16:30:00',
            'start_km' => 42150,
            'end_km' => 42190,
            'distance_km' => 40,
            'end_fuel_percentage' => 100,
            'is_full_compliant' => true,
            'fuel_cost_idr' => 65000,
            'purpose' => 'Antar Scaffolding & Perlengkapan Event',
            'status' => 'completed',
        ]);

        TripLog::create([
            'vehicle_id' => $granMax->id,
            'driver_id' => $drivers['Agus']->id,
            'departed_at' => '2026-12-11 09:00:00',
            'returned_at' => '2026-12-11 18:00:00',
            'start_km' => 64770,
            'end_km' => 64820,
            'distance_km' => 50,
            'end_fuel_percentage' => 100,
            'is_full_compliant' => true,
            'fuel_cost_idr' => 80000,
            'purpose' => 'Loading Tenda & Backdrop Pameran',
            'status' => 'completed',
        ]);

        TripLog::create([
            'vehicle_id' => $xl7->id,
            'driver_id' => $drivers['Ichwan']->id,
            'departed_at' => '2026-12-14 10:00:00',
            'returned_at' => '2026-12-14 15:30:00',
            'start_km' => 31425,
            'end_km' => 31450,
            'distance_km' => 25,
            'end_fuel_percentage' => 100,
            'is_full_compliant' => true,
            'fuel_cost_idr' => 50000,
            'purpose' => 'Survey Lokasi & Koordinasi Klien',
            'status' => 'completed',
        ]);
    }
}