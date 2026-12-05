<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_attachments', function (Blueprint $table) {
            $table->id();

            // If a report is ever removed, its photo records go with it.
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();

            // report = reporter's photos, progress = staff's work photos, completion = final photos
            $table->enum('stage', ['report', 'progress', 'completion'])->default('report');

            // The image file itself is stored in the storage folder, never in the database.
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->unsignedInteger('size'); // bytes

            $table->timestamps();

            $table->index(['report_id', 'stage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_attachments');
    }
};
