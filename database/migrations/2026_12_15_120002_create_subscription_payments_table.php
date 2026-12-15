<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10)->default('TZS');
            $table->enum('method', ['bank_transfer', 'mobile_money', 'card', 'cash', 'other'])->default('bank_transfer');
            $table->string('reference')->nullable()->unique();
            $table->dateTime('paid_at')->nullable();
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['subscription_id', 'status'], 'subpay_sub_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_payments');
    }
};
