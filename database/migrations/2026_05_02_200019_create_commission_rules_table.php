<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('commission_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 30);           // consultation, teleconsultation, pharmacy, lab
            $table->string('entity_type', 30)->nullable(); // medecin, structure, platform
            $table->unsignedBigInteger('entity_id')->nullable(); // nullable = applies to all
            $table->decimal('platform_rate', 5, 2)->default(10.00);   // % to LOBIKO
            $table->decimal('provider_rate', 5, 2)->default(90.00);   // % to provider
            $table->boolean('is_active')->default(true);
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_rules');
    }
};
