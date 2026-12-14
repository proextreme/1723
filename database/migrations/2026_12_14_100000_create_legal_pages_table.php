<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The three legal text pages are fixed: they are created here (so every
     * environment has them after `migrate`) and only their body is edited in
     * the Admin Panel.
     */
    public function up(): void
    {
        Schema::create('legal_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->longText('body_html')->nullable();
            $table->timestamps();
        });

        $now = now();

        DB::table('legal_pages')->insert([
            ['slug' => 'privacy-policy', 'title' => 'Privacy Policy', 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'cookie-policy', 'title' => 'Cookie Policy', 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'terms', 'title' => 'Terms & Conditions', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_pages');
    }
};
