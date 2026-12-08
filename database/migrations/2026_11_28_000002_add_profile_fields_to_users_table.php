<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nis', 20)->nullable()->after('email');
            $table->string('rayon', 50)->nullable()->after('nis');
            $table->string('pembimbing_siswa', 100)->nullable()->after('rayon');
            $table->string('sekolah', 100)->default('SMK Wikrama Bogor')->after('pembimbing_siswa');
            $table->string('foto_profil')->nullable()->after('sekolah');
            $table->text('bio')->nullable()->after('foto_profil');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nis', 'rayon', 'pembimbing_siswa', 'sekolah', 'foto_profil', 'bio']);
        });
    }
};
