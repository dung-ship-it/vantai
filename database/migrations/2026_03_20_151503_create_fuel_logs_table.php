<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();

            $table->date('log_date');
            $table->unsignedInteger('km_before');           // KM lúc đổ
            $table->unsignedInteger('km_after')->nullable(); // KM sau (từ lần đổ tiếp)
            $table->decimal('liters_filled', 8, 2);         // Số lít đổ
            $table->decimal('amount', 12, 2);               // Số tiền
            $table->string('receipt_img')->nullable();       // Ảnh hóa đơn

            // KPI tính sau khi có km_after
            $table->decimal('actual_consumption', 8, 4)->nullable(); // lít/100km
            $table->decimal('efficiency_rate', 8, 4)->nullable();    // % so định mức

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_logs');
    }
};