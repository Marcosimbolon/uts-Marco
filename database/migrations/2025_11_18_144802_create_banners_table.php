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
    Schema::create('banners', function (Blueprint $table) {
        $table->id();
        $table->string('image'); // Untuk menyimpan path gambar
        $table->string('title')->nullable(); // Judul banner (opsional)
        $table->string('alt_text')->nullable(); // Text alternatif (opsional)
        $table->boolean('is_active')->default(true); // Status aktif
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
