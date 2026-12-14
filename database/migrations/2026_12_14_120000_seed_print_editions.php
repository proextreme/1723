<?php

use Database\Seeders\PrintEditionSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Loads the Figma print editions when none exist yet, so every environment
     * gets the page content on `migrate`.
     */
    public function up(): void
    {
        (new PrintEditionSeeder)->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Editions are managed in the Admin Panel; nothing to undo.
    }
};
