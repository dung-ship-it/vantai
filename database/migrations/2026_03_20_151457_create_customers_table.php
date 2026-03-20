<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            // Thông tin cơ bản
            $table->string('company_name');
            $table->string('short_name')->nullable();
            $table->string('customer_code')->unique();   // KH001, KH002...

            // Thông tin pháp lý
            $table->string('tax_code')->nullable();
            $table->text('legal_address')->nullable();
            $table->text('invoice_address')->nullable();
            $table->string('legal_representative')->nullable();
            $table->string('representative_title')->nullable();

            // Thông tin liên hệ
            $table->string('primary_contact_name')->nullable();
            $table->string('primary_contact_phone')->nullable();
            $table->string('primary_contact_email')->nullable();

            // Thông tin thanh toán
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_branch')->nullable();
            $table->unsignedInteger('payment_terms')->default(30);  // số ngày
            $table->enum('billing_cycle', ['weekly', 'monthly', 'custom'])->default('monthly');
            $table->unsignedTinyInteger('billing_day')->nullable(); // ngày chốt

            $table->boolean('is_active')->default(true);
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};