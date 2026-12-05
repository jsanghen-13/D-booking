<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')->constrained('reports')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();

            $table->unsignedTinyInteger('rating');            // 1 to 5 stars (checked below)
            $table->boolean('is_resolved');                   // "Has the problem been resolved?"
            $table->text('comment')->nullable();
            $table->boolean('reopen_requested')->default(false);

            $table->timestamps();

            // Not unique: a reopened report can be resolved and rated again.
            $table->index('report_id');
        });

        // The database itself rejects any rating outside 1 to 5.
        DB::statement('ALTER TABLE feedback ADD CONSTRAINT feedback_rating_between_1_and_5 CHECK (rating BETWEEN 1 AND 5)');
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
