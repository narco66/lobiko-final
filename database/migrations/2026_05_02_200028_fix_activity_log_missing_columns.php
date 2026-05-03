<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $table = config('activitylog.table_name', 'activity_log');
        $conn  = config('activitylog.database_connection');

        Schema::connection($conn)->table($table, function (Blueprint $table) {
            if (!Schema::hasColumn('activity_log', 'event')) {
                $table->string('event')->nullable();
            }
            if (!Schema::hasColumn('activity_log', 'batch_uuid')) {
                $table->uuid('batch_uuid')->nullable();
            }
        });
    }

    public function down(): void
    {
        // no-op: columns were missing; no need to drop on rollback
    }
};
