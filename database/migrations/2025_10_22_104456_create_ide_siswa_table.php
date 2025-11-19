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
        Schema::create('ide_siswa', function (Blueprint $table) {
            $table->id();
            $table->string('id_siswa')->unique(); // contoh: S001, S002
            $table->string('nama');
            $table->text('ide');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ide_siswa');
    }
};
