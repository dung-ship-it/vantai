<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statement_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('statement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();

            // Snapshot tại thời điểm chốt
            $table->string('vehicle_plate_snapshot');
            $table->string('pricing_mode_snapshot');            // combo | standard
            $table->unsignedInteger('total_km_snapshot')->default(0);

            // COMBO snapshot
            $table->decimal('combo_monthly_price_snapshot', 15, 2)->nullable();
            $table->unsignedInteger('combo_km_limit_snapshot')->nullable();
            $table->decimal('over_km_price_snapshot', 10, 2)->nullable();
            $table->unsignedInteger('over_km_actual')->default(0);

            // STANDARD snapshot
            $table->decimal('standard_price_per_km_snapshot', 10, 2)->nullable();

            // Phụ phí
            $table->decimal('toll_fee', 12, 2)->default(0);
            $table->decimal('surcharge_amount', 12, 2)->default(0);

            // Tổng dòng
            $table->decimal('line_total', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statement_lines');
    }
};