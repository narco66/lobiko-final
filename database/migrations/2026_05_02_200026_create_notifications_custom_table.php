<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notifications_custom', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 50); // appointment_reminder, payment_confirmed, result_ready, etc.
            $table->string('title');
            $table->text('body');
            $table->json('data')->nullable();
            $table->string('channel', 20)->default('in_app'); // in_app, sms, email, push
            $table->string('status', 20)->default('unread'); // unread, read
            $table->morphs('notifiable'); // the related entity
            $table->timestamp('read_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications_custom');
    }
};
