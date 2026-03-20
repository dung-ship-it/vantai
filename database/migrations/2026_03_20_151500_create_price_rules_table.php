<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('price_book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete(); // biển số cụ thể

            $table->enum('pricing_mode', ['combo', 'standard'])->default('standard');

            // COMBO
            $table->decimal('combo_monthly_price', 15, 2)->nullable();  // 40,000,000đ
            $table->unsignedInteger('combo_km_limit')->nullable();       // 3,000km/tháng
            $table->decimal('over_km_price', 10, 2)->nullable();         // 8,000đ/km vượt

            // STANDARD
            $table->decimal('standard_price_per_km', 10, 2)->nullable(); // Xđ/km

            // Phụ phí
            $table->boolean('toll_included')->default(false);
            $table->decimal('night_surcharge', 5, 2)->default(0);       // %
            $table->decimal('holiday_surcharge', 5, 2)->default(0);     // %
            $table->decimal('waiting_fee_per_hour', 10, 2)->default(0);

            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_rules');
    }
};