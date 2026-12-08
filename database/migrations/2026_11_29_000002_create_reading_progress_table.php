<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('kelas'); // 10 atau 11
            $table->unsignedTinyInteger('bab');   // 1 s/d 6
            $table->boolean('is_completed')->default(true);
            $table->dateTime('last_read_at');
            $table->timestamps();

            $table->unique(['user_id', 'kelas', 'bab']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_progress');
    }
};
