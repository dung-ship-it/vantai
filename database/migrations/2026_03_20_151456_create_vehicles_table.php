<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number')->unique();   // Biển số, uppercase
            $table->foreignId('vehicle_type_id')->constrained()->restrictOnDelete();
            $table->decimal('fuel_quota', 8, 2)->nullable();   // lít/100km
            $table->decimal('capacity', 8, 2)->nullable();     // tấn

            // Thời hạn pháp lý
            $table->date('registration_expiry')->nullable();   // Đăng kiểm
            $table->date('insurance_expiry')->nullable();      // Bảo hiểm
            $table->date('road_tax_expiry')->nullable();       // Phí đường bộ
            $table->date('fire_insurance_expiry')->nullable(); // PCCC

            $table->text('note')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};