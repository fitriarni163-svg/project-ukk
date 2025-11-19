<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('respon_gurus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_siswa')->nullable();
            $table->text('respon')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('respon_gurus');
    }
};
