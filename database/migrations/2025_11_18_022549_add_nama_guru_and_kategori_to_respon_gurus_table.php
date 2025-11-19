<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('respon_gurus', function (Blueprint $table) {
            $table->string('nama_guru')->nullable();
            $table->string('kategori')->nullable();
        });
    }

    public function down()
    {
        Schema::table('respon_gurus', function (Blueprint $table) {
            $table->dropColumn(['nama_guru', 'kategori']);
        });
    }
};
