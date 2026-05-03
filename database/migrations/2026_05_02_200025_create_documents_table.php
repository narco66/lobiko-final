<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('type', 30); // ordonnance, resultat_labo, compte_rendu, radio, autre
            $table->string('title');
            $table->string('file_path');
            $table->string('mime_type', 50)->nullable();
            $table->unsignedInteger('file_size')->nullable(); // bytes
            $table->morphs('documentable'); // consultation, lab_result, prescription
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
