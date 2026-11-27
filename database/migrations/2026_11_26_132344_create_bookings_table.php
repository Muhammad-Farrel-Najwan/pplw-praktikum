<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('field_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('source')->index();
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->text('notes')->nullable();
            $table->timestampTz('start_at');
            $table->timestampTz('end_at');
            $table->unsignedTinyInteger('duration_hours');
            $table->unsignedInteger('price_per_hour');
            $table->unsignedInteger('total_price');
            $table->string('payment_type')->nullable();
            $table->string('status')->default('pending_payment')->index();
            $table->string('cancelled_by')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('terms_accepted_at')->nullable();
            $table->unsignedInteger('paid_amount')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('settlement_reminder_24h_at')->nullable();
            $table->timestamp('settlement_reminder_3h_at')->nullable();
            $table->timestamps();

            $table->index(['field_id', 'status', 'start_at']);
            $table->index(['user_id', 'status']);
            $table->index(['status', 'expires_at']);
            $table->index(['status', 'end_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
