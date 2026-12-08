<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamLog;
use App\Models\ExamSession;
use App\Models\Question;
use App\Models\Rombel;
use App\Models\StudentAnswer;
use Illuminate\Http\Request;

class ExamControlController extends Controller
{
    /**
     * Menampilkan halaman Manajemen Ujian, Sakelar Kontrol, serta Filter & Sorting Siswa.
     */
    public function index(Request $request)
    {
        // 1. Data Seluruh Ujian
        $exams = Exam::withCount(['questions', 'sessions'])->orderBy('tingkat_kelas')->get();

        // 2. Data Seluruh Rombel untuk Filter
        $rombels = Rombel::orderBy('tingkat_kelas')->orderBy('nama_rombel')->get();

        // 3. Query Siswa yang Sudah Menyelesaikan Ujian (dengan Filter & Sorting)
        $sessionQuery = ExamSession::with(['user.rombel', 'exam'])
            ->where('status', 'selesai');

        // Filter Rombel
        if ($request->filled('rombel_id')) {
            $rombelId = $request->rombel_id;
            $sessionQuery->whereHas('user', function ($q) use ($rombelId) {
                $q->where('rombel_id', $rombelId);
            });
        }

        // Filter Ujian
        if ($request->filled('exam_id')) {
            $sessionQuery->where('exam_id', $request->exam_id);
        }

        // Filter Status Ketuntasan KKM
        if ($request->filled('status_kkm')) {
            if ($request->status_kkm === 'remedial') {
                $sessionQuery->where('total_skor', '<', 75);
            } elseif ($request->status_kkm === 'tuntas') {
                $sessionQuery->where('total_skor', '>=', 75);
            }
        }

        // Filter Pencarian Nama / NIS Siswa
        if ($request->filled('q')) {
            $search = $request->q;
            $sessionQuery->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // Sorting Data Siswa
        $sortBy = $request->get('sort', 'terbaru');
        switch ($sortBy) {
            case 'rombel':
                $sessionQuery->join('users', 'exam_sessions.user_id', '=', 'users.id')
                    ->leftJoin('rombels', 'users.rombel_id', '=', 'rombels.id')
                    ->orderBy('rombels.nama_rombel')
                    ->orderBy('users.name')
                    ->select('exam_sessions.*');
                break;
            case 'nilai_desc':
                $sessionQuery->orderByDesc('total_skor');
                break;
            case 'nilai_asc':
                $sessionQuery->orderBy('total_skor');
                break;
            case 'nama_asc':
                $sessionQuery->join('users', 'exam_sessions.user_id', '=', 'users.id')
                    ->orderBy('users.name')
                    ->select('exam_sessions.*');
                break;
            case 'terbaru':
            default:
                $sessionQuery->orderByDesc('waktu_selesai');
                break;
        }

        $completedSessions = $sessionQuery->paginate(15)->withQueryString();

        // 4. Audit Log dari Trigger Database MySQL (after_exam_session_finished)
        $auditLogs = ExamLog::orderByDesc('id')->take(10)->get();

        return view('admin.exam_control.index', compact(
            'exams',
            'rombels',
            'completedSessions',
            'auditLogs'
        ));
    }

    /**
     * Menyimpan Ulangan / Ujian Baru yang dibuat mandiri oleh Admin.
     */
    public function storeExam(Request $request)
    {
        $validated = $request->validate([
            'judul'         => ['required', 'string', 'max:255'],
            'deskripsi'     => ['nullable', 'string'],
            'tingkat_kelas' => ['required', 'string', 'in:10,11'],
            'semester'      => ['required', 'integer', 'in:1,2'],
            'durasi_menit'  => ['required', 'integer', 'min:5', 'max:180'],
            'kkm'           => ['required', 'integer', 'min:50', 'max:100'],
        ]);

        $exam = Exam::create(array_merge($validated, [
            'is_active' => true, // default dibuka
        ]));

        return redirect()->route('admin.ujian.soal.index', $exam->id)
            ->with('success', "Ulangan '{$exam->judul}' berhasil dibuat! Sekarang silakan masukkan butir-butir soal.");
    }

    /**
     * Memperbarui informasi ulangan.
     */
    public function updateExam(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'judul'         => ['required', 'string', 'max:255'],
            'deskripsi'     => ['nullable', 'string'],
            'tingkat_kelas' => ['required', 'string', 'in:10,11'],
            'semester'      => ['required', 'integer', 'in:1,2'],
            'durasi_menit'  => ['required', 'integer', 'min:5', 'max:180'],
            'kkm'           => ['required', 'integer', 'min:50', 'max:100'],
        ]);

        $exam->update($validated);

        return redirect()->back()->with('success', "Informasi ulangan '{$exam->judul}' berhasil diperbarui.");
    }

    /**
     * Menghapus ulangan beserta seluruh soal dan riwayatnya.
     */
    public function destroyExam(Exam $exam)
    {
        $judul = $exam->judul;
        $exam->delete();

        return redirect()->route('admin.ujian.index')->with('success', "Ulangan '{$judul}' berhasil dihapus.");
    }

    /**
     * Mengubah status sakelar ujian (Buka / Kunci).
     */
    public function toggle(Exam $exam)
    {
        $exam->is_active = !$exam->is_active;
        $exam->save();

        $statusText = $exam->is_active ? 'DIBUKA (Siswa dapat mengerjakan ujian sekarang)' : 'DIKUNCI (Akses ujian bagi siswa dinonaktifkan)';

        return redirect()->back()->with('success', "Sakelar ujian '{$exam->judul}' berhasil diubah menjadi: {$statusText}.");
    }

    /**
     * Halaman Kelola Bank Soal untuk suatu Ujian.
     */
    public function questions(Exam $exam)
    {
        $questions = $exam->questions()->orderBy('nomor_urut')->get();

        return view('admin.exam_control.questions', compact('exam', 'questions'));
    }

    /**
     * Menambahkan butir soal baru ke ujian.
     */
    public function storeQuestion(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'pertanyaan'    => ['required', 'string'],
            'pilihan_a'     => ['required', 'string'],
            'pilihan_b'     => ['required', 'string'],
            'pilihan_c'     => ['required', 'string'],
            'pilihan_d'     => ['required', 'string'],
            'kunci_jawaban' => ['required', 'string', 'in:A,B,C,D'],
            'bobot'         => ['required', 'integer', 'min:1', 'max:100'],
            'pembahasan'    => ['nullable', 'string'],
        ]);

        $nextNum = ($exam->questions()->max('nomor_urut') ?? 0) + 1;

        Question::create(array_merge($validated, [
            'exam_id'    => $exam->id,
            'nomor_urut' => $nextNum,
        ]));

        return redirect()->back()->with('success', "Soal nomor {$nextNum} berhasil ditambahkan!");
    }

    /**
     * Memperbarui butir soal yang sudah ada.
     */
    public function updateQuestion(Request $request, Question $question)
    {
        $validated = $request->validate([
            'pertanyaan'    => ['required', 'string'],
            'pilihan_a'     => ['required', 'string'],
            'pilihan_b'     => ['required', 'string'],
            'pilihan_c'     => ['required', 'string'],
            'pilihan_d'     => ['required', 'string'],
            'kunci_jawaban' => ['required', 'string', 'in:A,B,C,D'],
            'bobot'         => ['required', 'integer', 'min:1', 'max:100'],
            'pembahasan'    => ['nullable', 'string'],
        ]);

        $question->update($validated);

        return redirect()->back()->with('success', "Soal nomor {$question->nomor_urut} berhasil diperbarui.");
    }

    /**
     * Menghapus butir soal.
     */
    public function destroyQuestion(Question $question)
    {
        $examId = $question->exam_id;
        $num = $question->nomor_urut;
        $question->delete();

        // Rasionalkan kembali nomor urut soal
        $questions = Question::where('exam_id', $examId)->orderBy('nomor_urut')->get();
        foreach ($questions as $idx => $q) {
            $q->update(['nomor_urut' => $idx + 1]);
        }

        return redirect()->back()->with('success', "Soal nomor {$num} berhasil dihapus.");
    }

    /**
     * Memberikan penugasan ulang remedial kepada siswa yang nilainya di bawah KKM.
     */
    public function grantRemedial(Request $request, ExamSession $session)
    {
        $request->validate([
            'remedial_note' => ['nullable', 'string', 'max:255'],
        ]);

        $note = $request->input('remedial_note') ?: 'Silakan pelajari kembali materi dan kerjakan ulang soal pemantapan ini.';

        $session->update([
            'is_remedial_granted' => true,
            'remedial_note'       => $note,
        ]);

        return redirect()->back()->with('success', "Penugasan remedial berhasil diberikan kepada siswa {$session->user->name}. Siswa sekarang dapat mengerjakan ulang ujian.");
    }

    /**
     * Mereset sesi ujian siswa secara langsung (pilihan alternatif untuk guru).
     */
    public function resetSession(ExamSession $session)
    {
        $namaSiswa = $session->user->name;

        StudentAnswer::where('exam_session_id', $session->id)->delete();

        $session->update([
            'status'              => 'sedang_mengerjakan',
            'waktu_mulai'         => now(),
            'waktu_selesai'       => null,
            'total_skor'          => 0,
            'jumlah_benar'        => 0,
            'jumlah_salah'        => 0,
            'is_remedial_granted' => false,
            'remedial_note'       => null,
        ]);

        return redirect()->back()->with('success', "Sesi ujian siswa {$namaSiswa} telah direset total. Siswa dapat langsung memulai ujian kembali.");
    }
}
