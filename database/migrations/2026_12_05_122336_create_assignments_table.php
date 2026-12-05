<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')->constrained('reports')->restrictOnDelete();
            $table->foreignId('staff_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();

            $table->dateTime('assigned_at');
            $table->dateTime('acknowledged_at')->nullable();
            $table->dateTime('completed_at')->nullable();

            // Reassigning adds a new row and sets the old one to false, so history is kept.
            // "Only one current row per report" is guaranteed by the application.
            $table->boolean('is_current')->default(true);

            $table->timestamps();

            $table->index(['report_id', 'is_current']);
            $table->index(['staff_id', 'is_current']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
