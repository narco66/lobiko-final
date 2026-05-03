<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('reference')->unique();
            $table->foreignId('payer_id')->constrained('users')->cascadeOnDelete();
            $table->morphs('payable'); // appointment, invoice, etc.
            $table->unsignedBigInteger('amount');
            $table->string('currency', 5)->default('XAF');
            $table->string('gateway', 30); // mtn_money, airtel_money, orange_money, card, wallet
            $table->string('gateway_reference')->nullable();
            $table->string('gateway_status')->nullable();
            $table->string('status', 20)->default('pending'); // pending, processing, completed, failed, refunded
            $table->json('gateway_response')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();

            $table->index(['payer_id', 'status']);
            $table->index('reference');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
