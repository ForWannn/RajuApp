<?php

// database/migrations/2026_12_15_000001_create_fleetlog_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Master Unit Mobil Kantor
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // cth: Suzuki Carry Pick Up
            $table->string('plate_number')->unique(); // cth: BG 8421 UB
            $table->string('image_url')->nullable();
            $table->unsignedInteger('current_odometer'); // KM terakhir otomatis terupdate
            $table->unsignedInteger('last_oil_change_km'); // KM saat ganti oli terakhir
            $table->unsignedInteger('oil_interval_km')->default(5000);
            $table->unsignedTinyInteger('fuel_percentage')->default(100); // Wajib 100% saat ready
            $table->enum('status', ['available', 'in_use', 'maintenance'])->default('available');
            $table->timestamps();
        });

        // 2. Master Driver Kantor (Aipat, Aji, Andri, Genta, Agus, dll.)
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('pin', 6)->default('123456'); // Login cepat tanpa ribet
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Logbook Perjalanan (Pengganti Buku Tulis)
        Schema::create('trip_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('driver_id')->constrained()->cascadeOnDelete();
            
            // Data Check-Out (Berangkat)
            $table->dateTime('departed_at');
            $table->unsignedInteger('start_km');
            $table->string('purpose'); // cth: Loading Pameran Mall OPI
            $table->string('start_odometer_photo')->nullable();

            // Data Check-In (Pulang)
            $table->dateTime('returned_at')->nullable();
            $table->unsignedInteger('end_km')->nullable();
            $table->unsignedInteger('distance_km')->nullable(); // Otomatis: end_km - start_km
            
            // Validasi SOP BBM Wajib Full
            $table->unsignedTinyInteger('end_fuel_percentage')->nullable(); // Target: 100
            $table->boolean('is_full_compliant')->default(true);
            $table->string('fuel_exception_reason')->nullable(); // Diisi jika < 100%
            $table->unsignedInteger('fuel_cost_idr')->default(0); // Isi Bensin (Rp)
            $table->string('fuel_receipt_photo')->nullable();
            $table->string('end_odometer_photo')->nullable();

            $table->enum('status', ['ongoing', 'completed'])->default('ongoing');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_logs');
        Schema::dropIfExists('drivers');
        Schema::dropIfExists('vehicles');
    }
};