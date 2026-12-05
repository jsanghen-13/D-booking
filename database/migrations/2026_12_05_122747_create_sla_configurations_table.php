<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sla_configurations', function (Blueprint $table) {
            $table->id();

            // One row per priority. The administrator edits target_hours; no policy is hardcoded here.
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->unique();
            $table->unsignedInteger('target_hours');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sla_configurations');
    }
};
