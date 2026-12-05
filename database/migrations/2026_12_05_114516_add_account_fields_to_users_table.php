<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migration: add the CIRMS account columns to "users".
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Staff approval workflow. Default is "pending" so an account created
            // without an explicit status stays blocked until someone approves it.
            $table->enum('registration_status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->after('remember_token');

            // The admin who approved or rejected the account (a user pointing at a user).
            $table->foreignId('reviewed_by')
                ->nullable()
                ->after('registration_status')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            $table->text('rejection_reason')->nullable()->after('reviewed_at');

            // Deactivate instead of delete, so report history stays intact.
            $table->boolean('is_active')->default(true)->after('rejection_reason');

            // The admin approval queue filters by status.
            $table->index('registration_status');
        });
    }

    /**
     * Undo the migration (used by "php artisan migrate:rollback").
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['registration_status']);
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn(['registration_status', 'reviewed_at', 'rejection_reason', 'is_active']);
        });
    }
};
