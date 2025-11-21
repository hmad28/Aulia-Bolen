<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('header_settings', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->nullable();        // Nomor telepon
            $table->string('discount')->nullable();     // Text diskon
            $table->string('logo_type')->default('text'); // 'text' atau 'image'
            $table->string('logo_text')->nullable();   // Jika text
            $table->string('logo_path')->nullable();   // Jika gambar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('header_settings');
    }
};
