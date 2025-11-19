<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
      public function up(): void
  {
         Schema::create('pengalaman', function (Blueprint $table) {
           $table->id();
           $table->string('tempat_magang');
           $table->string('tanggal_mulai');
           $table->string('tanggal_selesai');
           $table->text('deskripsi');
           $table->timestamps();
    });
  }


    public function down(): void
    {
        Schema::dropIfExists('pengalaman');
    }
};
