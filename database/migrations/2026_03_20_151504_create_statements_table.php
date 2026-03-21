<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('statements')) {
            Schema::create('statements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained()->restrictOnDelete();
                $table->string('statement_code')->unique();
                $table->unsignedSmallInteger('period_year');
                $table->unsignedTinyInteger('period_month');

                $table->enum('status', [
                    'draft',
                    'sent',
                    'confirmed',
                    'locked',
                ])->default('draft');

                $table->decimal('total_amount', 15, 2)->default(0);
                $table->decimal('total_km', 12, 2)->default(0);

                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('confirmed_at')->nullable();
                $table->foreignId('locked_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('locked_at')->nullable();

                $table->text('note')->nullable();
                $table->timestamps();
            });
        }

        // Thêm FK cho trips.statement_id
        if (Schema::hasTable('trips') && Schema::hasColumn('trips', 'statement_id')) {
            $hasForeignKey = collect(Schema::getForeignKeys('trips'))
                ->contains(fn($fk) => in_array('statement_id', $fk['columns']));

            if (!$hasForeignKey) {
                Schema::table('trips', function (Blueprint $table) {
                    $table->foreign('statement_id')->references('id')->on('statements')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropForeign(['statement_id']);
        });
        Schema::dropIfExists('statements');
    }
};