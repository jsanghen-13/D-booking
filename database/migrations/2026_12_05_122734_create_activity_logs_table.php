<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // Empty (NULL) for actions done by the system itself, e.g. the overdue check.
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();

            $table->string('action', 100);          // e.g. report.assigned

            // Which record was affected. Creates subject_type, subject_id and an index.
            $table->nullableMorphs('subject');

            $table->json('properties')->nullable(); // old and new values
            $table->string('ip_address', 45)->nullable(); // 45 characters fits IPv6

            // Log entries are never edited, so there is no updated_at.
            $table->timestamp('created_at')->useCurrent();

            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
