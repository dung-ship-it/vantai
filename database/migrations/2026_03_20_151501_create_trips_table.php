<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();

            $table->date('trip_date')->default(now());
            $table->string('pickup_location');
            $table->string('dropoff_location');

            $table->unsignedInteger('odometer_start')->nullable();
            $table->unsignedInteger('odometer_end')->nullable();
            $table->unsignedInteger('total_km')->nullable();

            $table->decimal('toll_fee', 12, 2)->default(0);
            $table->string('toll_receipt_img')->nullable();

            $table->text('note')->nullable();

            $table->enum('status', [
                'draft',
                'submitted',
                'approved',
                'completed',
                'confirmed',
                'rejected',
                'disputed',
            ])->default('draft');

            // Khách confirm
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at')->nullable();
            $table->text('rejection_reason')->nullable();

            // Dispatcher duyệt
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            // Billing — KHÔNG dùng FK vì statements chưa tồn tại
            // FK sẽ thêm sau trong migration statements
            $table->unsignedBigInteger('statement_id')->nullable();
            $table->boolean('is_billed')->default(false);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};