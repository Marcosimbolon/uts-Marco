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
    Schema::create('setting_seos', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // <--- Pastikan baris ini ada!
        $table->text('meta_description')->nullable();
        $table->string('keywords')->nullable();
        $table->string('robots')->default('index, follow');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting_seos');
    }
};
