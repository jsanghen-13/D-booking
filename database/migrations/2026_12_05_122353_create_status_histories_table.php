<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Must match reports.status exactly. If a status is ever added, change both tables.
    private array $statuses = [
        'submitted',
        'under_review',
        'assigned',
        'in_progress',
        'on_hold',
        'resolved',
        'closed',
        'rejected',
        'reopened',
    ];

    public function up(): void
    {
        Schema::create('status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')->constrained('reports')->restrictOnDelete();

            // NULL for the first entry (when the report is created).
            $table->enum('from_status', $this->statuses)->nullable();
            $table->enum('to_status', $this->statuses);

            $table->foreignId('changed_by')->constrained('users')->restrictOnDelete();
            $table->text('comment')->nullable();

            // History entries are never edited, so there is no updated_at.
            $table->timestamp('created_at')->useCurrent();

            $table->index(['report_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_histories');
    }
};
