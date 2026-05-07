<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up()
    {
        Schema::create('branch', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('npsn')->unique();  // Unique NPSN
            $table->string('subject');
            $table->string('address');
            $table->string('maplocation');  // Untuk menyimpan koordinat map
            $table->string('contact');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branch');
    }
};
