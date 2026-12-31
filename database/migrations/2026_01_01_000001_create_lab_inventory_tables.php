<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('building')->nullable();
            $table->string('pic_name')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 15, 2)->nullable();
            $table->string('condition', 30)->default('baik'); // baik, rusak_ringan, rusak_berat, dalam_perbaikan, tidak_aktif
            $table->string('status', 30)->default('aktif'); // aktif, nonaktif, dipinjam
            $table->unsignedInteger('calibration_interval_months')->default(12);
            $table->date('last_calibration_date')->nullable();
            $table->date('next_calibration_date')->nullable();
            $table->unsignedInteger('maintenance_interval_months')->default(6);
            $table->date('last_maintenance_date')->nullable();
            $table->date('next_maintenance_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipments')->cascadeOnDelete();
            $table->date('maintenance_date');
            $table->string('type', 30)->default('preventif'); // preventif, korektif, inspeksi
            $table->string('technician')->nullable();
            $table->text('description');
            $table->decimal('cost', 15, 2)->nullable();
            $table->string('condition_after', 30)->default('baik');
            $table->string('status', 30)->default('selesai'); // selesai, proses, dijadwalkan
            $table->date('next_due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('calibrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipments')->cascadeOnDelete();
            $table->date('calibration_date');
            $table->date('due_date')->nullable();
            $table->string('certificate_number')->nullable();
            $table->string('provider')->nullable();
            $table->string('result', 30)->default('lulus'); // lulus, lulus_bersyarat, tidak_lulus
            $table->decimal('cost', 15, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calibrations');
        Schema::dropIfExists('maintenances');
        Schema::dropIfExists('equipments');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('categories');
    }
};
