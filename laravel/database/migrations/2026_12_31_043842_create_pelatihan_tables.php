<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 60)->unique();
        });

        Schema::create('pelatihan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('jenis_id')->constrained('jenis');
            $table->enum('penyelenggara', ['bpsdmd', 'kabkota']);
            $table->date('mulai');
            $table->date('selesai');
            $table->unsignedSmallInteger('peserta')->nullable();
            $table->string('lokasi', 100)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelatihan');
        Schema::dropIfExists('jenis');
    }
};