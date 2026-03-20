<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // FK customers (customers đã tồn tại ở migration trước)
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();

            // Thông tin Driver
            $table->string('driver_license')->nullable()->after('phone');
            $table->date('license_expiry')->nullable()->after('driver_license');
            $table->string('employee_code')->nullable()->after('license_expiry');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn(['driver_license', 'license_expiry', 'employee_code']);
        });
    }
};