<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medecins', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('structure_id')->nullable()->constrained('structures')->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('specialty', 80)->nullable();
            $table->string('license_number')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('city', 60)->nullable();
            $table->text('address')->nullable();
            $table->text('bio')->nullable();
            $table->unsignedInteger('consultation_fee')->default(0);
            $table->unsignedInteger('teleconsultation_fee')->default(0);
            $table->string('status', 20)->default('pending');
            $table->boolean('is_available')->default(true);
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medecins');
    }
};
