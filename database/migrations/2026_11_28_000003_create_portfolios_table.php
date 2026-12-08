<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->string('tingkat_kelas', 20)->default('Kelas 10'); // 'Kelas 10' atau 'Kelas 11'
            $table->text('deskripsi');
            $table->string('gambar_cover')->nullable();
            $table->string('status', 30)->default('Draft Ulasan'); // 'Terverifikasi' atau 'Draft Ulasan'
            $table->unsignedTinyInteger('nilai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
