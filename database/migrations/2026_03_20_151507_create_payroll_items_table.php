<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->cascadeOnDelete();
            $table->foreignId('driver_id')->constrained('users')->restrictOnDelete();

            $table->unsignedInteger('total_trips')->default(0);
            $table->unsignedInteger('total_km')->default(0);
            $table->decimal('base_salary', 12, 2)->default(0);
            $table->decimal('fuel_bonus', 12, 2)->default(0);    // thưởng tiết kiệm xăng
            $table->decimal('kpi_bonus', 12, 2)->default(0);
            $table->decimal('deduction', 12, 2)->default(0);     // trừ KPI, phạt...
            $table->decimal('net_salary', 12, 2)->default(0);    // tổng thực nhận

            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_items');
    }
};