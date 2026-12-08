<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Ujian / CBT
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('tingkat_kelas', 10)->default('10'); // '10' atau '11'
            $table->unsignedTinyInteger('semester')->default(1);
            $table->integer('durasi_menit')->default(45);
            $table->boolean('is_active')->default(false); // Sakelar Kontrol Buka/Kunci Ujian oleh Admin
            $table->unsignedTinyInteger('kkm')->default(75);
            $table->timestamps();
        });

        // 2. Tabel Bank Soal Pilihan Ganda
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->integer('nomor_urut')->default(1);
            $table->text('pertanyaan');
            $table->text('pilihan_a');
            $table->text('pilihan_b');
            $table->text('pilihan_c');
            $table->text('pilihan_d');
            $table->char('kunci_jawaban', 1); // 'A', 'B', 'C', atau 'D'
            $table->integer('bobot')->default(10);
            $table->text('pembahasan')->nullable();
            $table->timestamps();
        });

        // 3. Tabel Sesi Ujian Siswa
        Schema::create('exam_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->decimal('total_skor', 5, 2)->default(0);
            $table->string('status', 30)->default('sedang_mengerjakan'); // 'sedang_mengerjakan', 'selesai'
            $table->integer('jumlah_benar')->default(0);
            $table->integer('jumlah_salah')->default(0);
            $table->timestamps();
        });

        // 4. Tabel Jawaban Detail Siswa (Transaksi Atomik)
        Schema::create('student_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_session_id')->constrained('exam_sessions')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->char('jawaban_dipilih', 1)->nullable();
            $table->boolean('is_correct')->default(false);
            $table->timestamps();
        });

        // 5. Tabel Audit Log Ujian (Untuk Rekam Hasil Trigger Database)
        Schema::create('exam_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_session_id');
            $table->unsignedBigInteger('user_id');
            $table->decimal('total_skor', 5, 2);
            $table->string('status', 50);
            $table->string('keterangan');
            $table->dateTime('logged_at');
        });

        // 6. MySQL Trigger: after_exam_session_finished
        // Mencatat log resmi secara otomatis di tingkat basis data saat status ujian berubah menjadi 'selesai'
        DB::unprepared("
            DROP TRIGGER IF EXISTS after_exam_session_finished;
            CREATE TRIGGER after_exam_session_finished
            AFTER UPDATE ON exam_sessions
            FOR EACH ROW
            BEGIN
                IF NEW.status = 'selesai' AND OLD.status != 'selesai' THEN
                    INSERT INTO exam_logs (exam_session_id, user_id, total_skor, status, keterangan, logged_at)
                    VALUES (NEW.id, NEW.user_id, NEW.total_skor, NEW.status, 'Sesi Ujian CBT BahasaKita selesai dan nilai telah dikunci resmi.', NOW());
                END IF;
            END;
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS after_exam_session_finished;");
        Schema::dropIfExists('exam_logs');
        Schema::dropIfExists('student_answers');
        Schema::dropIfExists('exam_sessions');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('exams');
    }
};
