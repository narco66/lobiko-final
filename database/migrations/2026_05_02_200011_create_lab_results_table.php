<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('lab_order_id')->constrained('lab_orders')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('structure_id')->nullable()->constrained('structures')->nullOnDelete();
            $table->string('analysis_name');
            $table->text('result_value')->nullable();
            $table->string('unit', 30)->nullable();
            $table->string('reference_range')->nullable();
            $table->string('flag', 10)->nullable(); // N (normal), H (high), L (low), C (critical)
            $table->text('interpretation')->nullable();
            $table->string('status', 20)->default('pending'); // pending, validated, delivered
            $table->string('file_path')->nullable(); // PDF attachment
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_results');
    }
};
