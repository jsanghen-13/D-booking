<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();

            // Building has no parent. A floor's parent is a building.
            // A room's parent is a floor. (The rules are enforced in the application.)
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('locations')
                ->restrictOnDelete();

            $table->enum('type', ['building', 'floor', 'room']);
            $table->string('name', 100);

            // For the campus map. Normally set on buildings only.
            // decimal(10,7) holds -180.0000000 to 180.0000000 (about 1 cm precision).
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Random ID printed inside the QR code. 36 characters = the length of a UUID.
            // "unique" still allows many empty (NULL) values.
            $table->char('qr_token', 36)->nullable()->unique();

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // The same name cannot repeat under one parent (e.g. two "Room 101" on one floor).
            // NOTE: MySQL treats NULL parents as all different, so building names
            // are checked in the application's validation instead.
            $table->unique(['parent_id', 'name']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
