<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('revenue_sharings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->foreignId('commission_rule_id')->nullable()->constrained('commission_rules')->nullOnDelete();
            $table->string('provider_type', 30); // medecin, structure
            $table->unsignedBigInteger('provider_id');
            $table->unsignedBigInteger('gross_amount');
            $table->decimal('platform_rate', 5, 2);
            $table->unsignedBigInteger('platform_amount');
            $table->unsignedBigInteger('provider_amount');
            $table->string('status', 20)->default('pending'); // pending, transferred, failed
            $table->timestamp('transferred_at')->nullable();
            $table->timestamps();

            $table->index(['provider_type', 'provider_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revenue_sharings');
    }
};
