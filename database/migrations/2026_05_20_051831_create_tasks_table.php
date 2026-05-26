<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {

            $table->id();

            $table->string('judul_tugas');
            $table->text('deskripsi_tugas');
            $table->string('mata_kuliah');
            $table->date('tanggal_deadline');
            $table->text('link_tugas');
            $table->text('link_pengumpulan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};