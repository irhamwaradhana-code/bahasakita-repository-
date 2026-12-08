<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi_links', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('kelas'); // 10 atau 11
            $table->unsignedTinyInteger('bab');   // 1 s/d 6
            $table->string('judul_bab');
            $table->text('google_form_url')->nullable();
            $table->string('deskripsi_tugas')->nullable();
            $table->timestamps();

            $table->unique(['kelas', 'bab']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi_links');
    }
};
