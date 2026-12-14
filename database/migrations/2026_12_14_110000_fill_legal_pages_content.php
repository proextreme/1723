<?php

use Database\Seeders\LegalPageSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Loads the approved legal copy into pages that are still empty, so every
     * environment gets it on `migrate` without a separate seed step.
     */
    public function up(): void
    {
        (new LegalPageSeeder)->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Content is edited in the Admin Panel; nothing to undo.
    }
};
