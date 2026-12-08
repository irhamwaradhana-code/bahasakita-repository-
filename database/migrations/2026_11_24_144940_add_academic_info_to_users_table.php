<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('siswa')->after('name');
            $table->string('fase_kelas', 10)->nullable()->after('role'); // '10' atau '11'
            $table->foreignId('rombel_id')->nullable()->after('fase_kelas')->constrained('rombels')->nullOnDelete();
            $table->string('semester_aktif', 10)->nullable()->after('rombel_id'); // '1' atau '2'
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['rombel_id']);
            $table->dropColumn(['role', 'fase_kelas', 'rombel_id', 'semester_aktif']);
        });
    }
};
