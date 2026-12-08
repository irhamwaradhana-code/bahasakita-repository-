<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\StudentAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    /**
     * Menampilkan daftar Ujian CBT (UTS / UAS) yang tersedia untuk siswa.
     */
    public function index()
    {
        $user = Auth::user();
        $tingkatKelas = $user->fase_kelas ? (string) $user->fase_kelas : '10';

        // Ambil ujian yang cocok dengan tingkat kelas siswa atau semua ujian
        $exams = Exam::with(['questions'])
            ->where('tingkat_kelas', $tingkatKelas)
            ->orWhereNull('tingkat_kelas')
            ->orderBy('semester')
            ->get();

        // Ambil riwayat sesi ujian siswa untuk mengetahui status pengerjaan
        $userSessions = ExamSession::where('user_id', $user->id)
            ->get()
            ->keyBy('exam_id');

        return view('student.exam.index', compact('exams', 'userSessions', 'user'));
    }

    /**
     * Memulai atau melanjutkan pengerjaan ujian CBT.
     */
    public function show(Exam $exam)
    {
        $user = Auth::user();

        // 1. Cek apakah ujian sedang dikunci oleh admin
        if (!$exam->is_active) {
            return redirect()->route('ujian.index')->with('error', 'Ujian ini sedang DIKUNCI oleh pengawas. Silakan tunggu instruksi pengawas.');
        }

        // 2. Ambil atau buat sesi ujian siswa
        $session = ExamSession::firstOrCreate(
            [
                'user_id' => $user->id,
                'exam_id' => $exam->id,
            ],
            [
                'waktu_mulai' => now(),
                'status'      => 'sedang_mengerjakan',
                'total_skor'  => 0,
            ]
        );

        // Jika siswa sudah menyelesaikan ujian, arahkan langsung ke halaman hasil
        if ($session->status === 'selesai') {
            return redirect()->route('ujian.result', $session->id)->with('info', 'Anda telah menyelesaikan ujian ini.');
        }

        // 3. Hitung sisa waktu pengerjaan (Timer Countdown)
        $durasiDetik = $exam->durasi_menit * 60;
        $detikBerjalan = now()->diffInSeconds($session->waktu_mulai);
        $sisaDetik = max(0, $durasiDetik - $detikBerjalan);

        // Jika waktu telah habis, otomatis submit
        if ($sisaDetik <= 0) {
            $this->finalizeSession($session, []);
            return redirect()->route('ujian.result', $session->id)->with('info', 'Waktu ujian telah habis. Jawaban Anda telah otomatis dikirim.');
        }

        // 4. Ambil soal dan jawaban tersimpan sebelumnya
        $questions = $exam->questions;
        $savedAnswers = StudentAnswer::where('exam_session_id', $session->id)
            ->pluck('jawaban_dipilih', 'question_id')
            ->toArray();

        return view('student.exam.show', compact('exam', 'session', 'questions', 'sisaDetik', 'savedAnswers'));
    }

    /**
     * Menyelesaikan ujian CBT dengan Database Transaction (Rubrik Penilaian 10 Poin).
     */
    public function submit(Request $request, Exam $exam)
    {
        $user = Auth::user();
        $session = ExamSession::where('user_id', $user->id)
            ->where('exam_id', $exam->id)
            ->firstOrFail();

        if ($session->status === 'selesai') {
            return redirect()->route('ujian.result', $session->id);
        }

        $submittedAnswers = $request->input('answers', []);

        // Eksekusi Database Transaction
        $this->finalizeSession($session, $submittedAnswers);

        return redirect()->route('ujian.result', $session->id)->with('success', 'Ujian berhasil diselesaikan! Hasil evaluasi Anda telah terbit.');
    }

    /**
     * Memproses penilaian dan mengunci sesi ujian di dalam DB::transaction.
     */
    private function finalizeSession(ExamSession $session, array $submittedAnswers): void
    {
        $questions = $session->exam->questions;
        $totalBobot = $questions->sum('bobot') ?: 100;
        $skorDidapat = 0;
        $jumlahBenar = 0;
        $jumlahSalah = 0;

        DB::transaction(function () use ($session, $questions, $submittedAnswers, $totalBobot, &$skorDidapat, &$jumlahBenar, &$jumlahSalah) {
            // Hapus jawaban lama sesi ini jika ada
            StudentAnswer::where('exam_session_id', $session->id)->delete();

            $insertData = [];

            foreach ($questions as $q) {
                $pilihan = $submittedAnswers[$q->id] ?? null;
                $isCorrect = ($pilihan && strtoupper($pilihan) === strtoupper($q->kunci_jawaban));

                if ($isCorrect) {
                    $skorDidapat += $q->bobot;
                    $jumlahBenar++;
                } else {
                    $jumlahSalah++;
                }

                $insertData[] = [
                    'exam_session_id' => $session->id,
                    'question_id'     => $q->id,
                    'jawaban_dipilih' => $pilihan,
                    'is_correct'      => $isCorrect,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ];
            }

            // Simpan detail jawaban siswa
            StudentAnswer::insert($insertData);

            // Hitung nilai akhir skala 100
            $skorAkhir = round(($skorDidapat / $totalBobot) * 100, 2);

            // Update sesi ujian -> Mengaktifkan MySQL Trigger 'after_exam_session_finished'
            $session->update([
                'status'        => 'selesai',
                'waktu_selesai' => now(),
                'total_skor'    => $skorAkhir,
                'jumlah_benar'  => $jumlahBenar,
                'jumlah_salah'  => $jumlahSalah,
            ]);
        });
    }

    /**
     * Menampilkan hasil ujian, perolehan nilai, dan pembahasan.
     */
    public function result(ExamSession $session)
    {
        if ($session->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat hasil ujian ini.');
        }

        $session->load(['exam.questions', 'answers']);
        $answersMap = $session->answers->keyBy('question_id');

        return view('student.exam.result', compact('session', 'answersMap'));
    }

    /**
     * Memulai ujian remedial jika pengajar telah memberikan izin/penugasan ulang.
     */
    public function startRemedial(ExamSession $session)
    {
        if ($session->user_id !== Auth::id()) {
            abort(403, 'Akses tidak sah.');
        }

        if (!$session->is_remedial_granted) {
            return redirect()->back()->with('error', 'Penugasan remedial belum diberikan oleh pengajar untuk ujian ini.');
        }

        // Cek apakah ujian saat ini dibuka oleh admin
        if (!$session->exam->is_active) {
            return redirect()->back()->with('error', 'Ujian saat ini sedang dikunci oleh pengawas. Hubungi guru Anda.');
        }

        // Reset sesi untuk pengerjaan ulang remedial
        DB::transaction(function () use ($session) {
            StudentAnswer::where('exam_session_id', $session->id)->delete();

            $session->update([
                'status'              => 'sedang_mengerjakan',
                'waktu_mulai'         => now(),
                'waktu_selesai'       => null,
                'total_skor'          => 0,
                'jumlah_benar'        => 0,
                'jumlah_salah'        => 0,
                'is_remedial_granted' => false, // Reset izin setelah dimulai
            ]);
        });

        return redirect()->route('ujian.show', $session->exam_id)->with('info', 'Sesi pengerjaan ulang remedial telah dimulai. Silakan jawab soal dengan teliti!');
    }
}
