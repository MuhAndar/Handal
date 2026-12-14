<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\SurveyAnswer;
use App\Models\SurveyCategory;
use App\Models\SurveyQuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SurveyController extends Controller
{
    public function start()
    {
        $user = Auth::user();
        if (!$user->school) return back()->with('error', 'Profil sekolah belum ada.');
        $existingSurvey = Survey::where('school_id', $user->school->id)
            ->where('year', date('Y'))
            ->first();

        if ($existingSurvey && !in_array($existingSurvey->status, ['draft', 'rejected'])) {
            return redirect()->route('school.dashboard')
                ->with('error', 'Asesmen Anda sedang dalam proses verifikasi atau telah selesai.');
        }
        $survey = Survey::firstOrCreate(
            ['school_id' => $user->school->id, 'year' => date('Y')],
            ['status' => 'draft', 'total_score' => 0]
        );
        if ($survey->status === 'submitted') {
            return redirect()->route('school.dashboard');
        }

        return redirect()->route('school.survey.step', 1);
    }

    // 2. Menampilkan Pertanyaan Per Kategori (Step)
    public function step($stepNumber)
    {
        $user = Auth::user();
        $survey = Survey::firstOrCreate(
            ['school_id' => $user->school->id, 'year' => date('Y')],
            ['status' => 'draft', 'total_score' => 0]
        );
        if (!in_array($survey->status, ['draft', 'rejected'])) {
            return redirect()->route('school.dashboard')
                ->with('error', 'Akses ditolak. Survei sedang dikunci.');
        }

        $categories = SurveyCategory::with('questions')->orderBy('id')->get();
        if ($categories->isEmpty()) {
            return redirect()->route('school.dashboard')
                ->with('error', 'Instrumen pertanyaan asesmen mandiri belum tersedia. Hubungi admin.');
        }
        if ($stepNumber < 1 || $stepNumber > $categories->count()) {
            return redirect()->route('school.dashboard');
        }

        $currentCategory = $categories[$stepNumber - 1];
        $currentCategory->load('questions.options');

        // KUNCI AGAR JAWABAN TIDAK HILANG
        $existingAnswers = SurveyAnswer::where('survey_id', $survey->id ?? 0)
            ->get()
            ->keyBy('question_id');

        return view('school.survey.wizard', [
            'currentStep' => $stepNumber,
            'totalSteps' => $categories->count(),
            'category' => $currentCategory,
            'allCategories' => $categories,
            'questions' => $currentCategory->questions,
            'existingAnswers' => $existingAnswers
        ]);
    }
    public function process(Request $request, $stepNumber)
    {
        $user = Auth::user();

        // 1. Cari data survei draft/rejected milik sekolah ini
        $survey = Survey::where('school_id', $user->school->id)
            ->where('year', date('Y'))
            ->whereIn('status', ['draft', 'rejected'])
            ->first();
        if (!$survey) {
            return redirect()->route('school.dashboard')
                ->with('error', 'Sesi survei tidak ditemukan atau sudah dikunci.');
        }
        if ($request->has('answers') && is_array($request->answers)) {
            $validOptions = \App\Models\SurveyQuestionOption::whereIn('question_id', array_keys($request->answers))
                ->get()
                ->groupBy('question_id');

            foreach ($request->answers as $questionId => $optionId) {
                $questionOptions = $validOptions->get($questionId);
                if (!$questionOptions || !$questionOptions->contains('id', (int) $optionId)) {
                    continue; // Abaikan ID pertanyaan atau opsi yang tidak valid
                }

                $existingAnswer = SurveyAnswer::where('survey_id', $survey->id)
                    ->where('question_id', $questionId)
                    ->first();

                $noteToSave = $existingAnswer ? $existingAnswer->validator_note : null;
                $isRevised = $existingAnswer ? (bool)$existingAnswer->is_revised : false;

                // Jika soal memiliki catatan validator dan sekolah mengubah jawabannya:
                if (!empty($noteToSave)) {
                    if ($existingAnswer && $existingAnswer->answer_value != $optionId) {
                        $isRevised = true;
                    }
                }

                SurveyAnswer::updateOrCreate(
                    [
                        'survey_id'   => $survey->id,
                        'question_id' => $questionId
                    ],
                    [
                        'answer_value'   => (int) $optionId,
                        'validator_note' => $noteToSave,
                        'is_revised'     => $isRevised,
                    ]
                );
            }
        }

        // 3. Logika Simpan Draft & Kembali ke Dashboard
        if ($request->input('action') === 'save_draft') {
            return redirect()->route('school.dashboard')
                ->with('success', 'Progres asesmen berhasil disimpan sebagai draft. Anda dapat melanjutkannya kapan saja.');
        }

        // 4. Logika Navigasi & Pengumpulan Langsung
        if ($request->input('action') === 'submit_final' || $request->has('submit_final')) {
            $totalQuestionsCount = \App\Models\SurveyQuestion::count();
            $answeredCount = SurveyAnswer::where('survey_id', $survey->id)
                ->whereNotNull('answer_value')
                ->count();

            if ($answeredCount < $totalQuestionsCount) {
                $unansweredCount = $totalQuestionsCount - $answeredCount;
                return redirect()->route('school.survey.step', $stepNumber)
                    ->with('error', "Belum dapat mengumpulkan: Masih ada {$unansweredCount} pertanyaan yang belum Anda jawab. Silakan lengkapi seluruh kategori.");
            }

            $this->calculateFinalScore($survey);
            return redirect()->route('school.dashboard')
                ->with('success', 'Asesmen berhasil dikumpulkan secara lengkap! Menunggu verifikasi dari tim validator.');
        }

        // Jika pengguna memilih lompat langsung ke kategori tertentu
        if ($request->filled('jump_to_step')) {
            $targetStep = (int) $request->jump_to_step;
            $totalSteps = SurveyCategory::count();
            if ($targetStep >= 1 && $targetStep <= $totalSteps) {
                return redirect()->route('school.survey.step', $targetStep);
            }
        }

        $totalSteps = SurveyCategory::count();

        if ($stepNumber < $totalSteps) {
            return redirect()->route('school.survey.step', $stepNumber + 1);
        } else {
            $totalQuestionsCount = \App\Models\SurveyQuestion::count();
            $answeredCount = SurveyAnswer::where('survey_id', $survey->id)
                ->whereNotNull('answer_value')
                ->count();

            if ($answeredCount < $totalQuestionsCount) {
                $unansweredCount = $totalQuestionsCount - $answeredCount;
                return redirect()->route('school.survey.step', $stepNumber)
                    ->with('error', "Belum dapat mengumpulkan: Masih ada {$unansweredCount} pertanyaan yang belum Anda jawab. Silakan lengkapi seluruh kategori atau gunakan tombol Simpan Draft.");
            }

            $this->calculateFinalScore($survey);
            return redirect()->route('school.dashboard')
                ->with('success', 'Asesmen berhasil disubmit! Menunggu verifikasi dari tim validator.');
        }
    }

    // 4. Logika Hitung Skor Asesmen Mandiri (Optimasi Query & Pembobotan 70%-30%)
    private function calculateFinalScore(Survey $survey)
    {
        $totalObtainedScore = 0;
        $maxPossibleScore = 0;
        $categories = SurveyCategory::with('questions.options')->get();

        // Ambil semua jawaban dalam 1 kueri terindeks (mencegah N+1 query)
        $answers = SurveyAnswer::where('survey_id', $survey->id)->get()->keyBy('question_id');

        foreach ($categories as $category) {
            foreach ($category->questions as $question) {
                $maxQuestionScore = $question->options->max('score_value');

                if (!$maxQuestionScore) continue;

                $maxPossibleScore += $maxQuestionScore;

                if (isset($answers[$question->id])) {
                    $selectedOption = $question->options->where('id', $answers[$question->id]->answer_value)->first();
                    if ($selectedOption) {
                        $totalObtainedScore += $selectedOption->score_value;
                    }
                }
            }
        }

        $selfScore = ($maxPossibleScore > 0) ? ($totalObtainedScore / $maxPossibleScore) * 100 : 0;
        $selfScore = round($selfScore, 2);

        $survey->update([
            'total_score' => $selfScore,
            'status' => 'submitted',
            'revision_status' => 'none',
        ]);

        if ($survey->school) {
            // Skor resmi hanya akan dipublikasikan setelah disetujui validator
            $survey->school->recalculateOverallScore();
        }

        \App\Http\Controllers\LandingController::clearLandingCache();
    }

    // 5. Menampilkan Hasil (Sudah Diperbaiki Keamanannya)
    public function result($id)
    {
        $user = Auth::user();

        if (!$user->school) {
            return redirect()->route('school.dashboard')->with('error', 'Profil sekolah tidak ditemukan.');
        }

        // KODE FINAL: Wajib filter dengan ID Sekolah yang sedang login
        $survey = Survey::with(['answers.question.options', 'answers.question.category'])
            ->where('school_id', $user->school->id) 
            ->where('id', $id) 
            ->firstOrFail();

        return view('school.survey.result', compact('survey'));
    }

    // 6. Ajukan Permohonan Revisi Jawaban ke Validator
    public function requestRevision(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->school) {
            return redirect()->route('school.dashboard')->with('error', 'Profil sekolah tidak ditemukan.');
        }

        $survey = Survey::where('school_id', $user->school->id)
            ->where('id', $id)
            ->firstOrFail();

        if (!in_array($survey->status, ['submitted', 'verified', 'approved'])) {
            return back()->with('error', 'Permohonan revisi hanya dapat diajukan untuk asesmen yang sudah dikumpulkan atau diverifikasi.');
        }

        if ($survey->revision_status === 'pending') {
            return back()->with('warning', 'Permohonan revisi Anda sedang dalam antrean peninjauan tim validator.');
        }

        $request->validate([
            'revision_reason' => 'required|string|max:1000',
        ], [
            'revision_reason.required' => 'Mohon tuliskan alasan pengajuan revisi Anda.',
        ]);

        $survey->update([
            'revision_status' => 'pending',
            'revision_reason' => trim($request->revision_reason),
            'revision_requested_at' => now(),
        ]);

        return back()->with('success', 'Permohonan revisi berhasil dikirim ke tim validator. Proses ini memerlukan waktu dan akan divalidasi terlebih dahulu oleh tim validator.');
    }

    // 7. Unduh Lencana Digital Resmi Sekolah Aman Digital (Untuk Predikat Maju / Unggul)
    public function downloadBadge($id)
    {
        $user = Auth::user();
        if (!$user->school) {
            return redirect()->route('school.dashboard')->with('error', 'Profil sekolah tidak ditemukan.');
        }

        $survey = Survey::with('school')
            ->where('school_id', $user->school->id)
            ->where('id', $id)
            ->firstOrFail();

        if (!$survey->has_digital_badge) {
            return back()->with('error', 'Lencana resmi hanya tersedia untuk predikat Sekolah Maju (Platinum) dan Sekolah Unggul Digital (Diamond) yang masih aktif.');
        }

        $schoolName = htmlspecialchars($survey->school->name, ENT_XML1, 'UTF-8');
        $npsn = htmlspecialchars($survey->school->npsn ?? '-', ENT_XML1, 'UTF-8');
        $predikat = htmlspecialchars($survey->rank_label, ENT_XML1, 'UTF-8');
        $tier = (float) $survey->total_score > 85 ? 'DIAMOND TIER' : 'PLATINUM TIER';
        $accent = (float) $survey->total_score > 85 ? '#a855f7' : '#06b6d4';
        $score = number_format((float) $survey->total_score, 1);
        $validUntil = $survey->effective_expires_at ? $survey->effective_expires_at->format('d M Y') : '-';
        $year = htmlspecialchars((string) ($survey->year ?? date('Y')), ENT_XML1, 'UTF-8');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="640" height="320" viewBox="0 0 640 320">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#0f172a"/>
      <stop offset="100%" stop-color="#1e293b"/>
    </linearGradient>
  </defs>
  <rect width="640" height="320" rx="24" fill="url(#bg)"/>
  <rect x="8" y="8" width="624" height="304" rx="20" fill="none" stroke="{$accent}" stroke-width="3" opacity="0.8"/>
  <text x="32" y="48" fill="{$accent}" font-family="Segoe UI, Arial, sans-serif" font-size="13" font-weight="800" letter-spacing="2">LENCANA RESMI SEKOLAH AMAN DIGITAL • HANDAL</text>
  <text x="32" y="92" fill="#ffffff" font-family="Segoe UI, Arial, sans-serif" font-size="24" font-weight="800">{$schoolName}</text>
  <text x="32" y="120" fill="#94a3b8" font-family="Segoe UI, Arial, sans-serif" font-size="13" font-weight="600">NPSN: {$npsn} • Periode Asesmen {$year}</text>
  <rect x="32" y="148" width="280" height="54" rx="14" fill="{$accent}" opacity="0.18"/>
  <text x="48" y="172" fill="{$accent}" font-family="Segoe UI, Arial, sans-serif" font-size="11" font-weight="800" letter-spacing="1.5">{$tier}</text>
  <text x="48" y="192" fill="#ffffff" font-family="Segoe UI, Arial, sans-serif" font-size="16" font-weight="800">{$predikat}</text>
  <rect x="332" y="148" width="130" height="54" rx="14" fill="#ffffff" opacity="0.08"/>
  <text x="350" y="170" fill="#94a3b8" font-family="Segoe UI, Arial, sans-serif" font-size="11" font-weight="700">SKOR MANDIRI</text>
  <text x="350" y="193" fill="#34d399" font-family="Segoe UI, Arial, sans-serif" font-size="18" font-weight="800">{$score} / 100</text>
  <text x="32" y="254" fill="#cbd5e1" font-family="Segoe UI, Arial, sans-serif" font-size="13" font-weight="600">Masa Berlaku Predikat (2 Tahun): s.d. {$validUntil}</text>
  <text x="32" y="282" fill="#64748b" font-family="Segoe UI, Arial, sans-serif" font-size="11">Diverifikasi oleh Tim Validator Program HANDAL • BBLSDM Komdigi Makassar</text>
</svg>
SVG;

        $filename = 'lencana-handal-' . ($survey->school->npsn ?? $survey->id) . '-' . ($survey->year ?? date('Y')) . '.svg';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Auto-save satu jawaban secara real-time saat memilih opsi agar progres tidak hilang.
     */
    public function autosave(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->school) {
            return response()->json(['saved' => false, 'message' => 'Profil sekolah tidak ditemukan.'], 403);
        }

        $validated = $request->validate([
            'question_id'  => 'required|integer|exists:survey_questions,id',
            'answer_value' => 'required|integer|exists:survey_question_options,id',
        ]);

        $isValidOption = SurveyQuestionOption::where('id', $validated['answer_value'])
            ->where('question_id', $validated['question_id'])
            ->exists();

        if (!$isValidOption) {
            return response()->json(['saved' => false, 'message' => 'Opsi jawaban tidak cocok dengan pertanyaan.'], 422);
        }

        $survey = Survey::firstOrCreate(
            ['school_id' => $user->school->id, 'year' => date('Y')],
            ['status' => 'draft', 'total_score' => 0]
        );

        if (!in_array($survey->status, ['draft', 'rejected'])) {
            return response()->json(['saved' => false, 'message' => 'Survei sudah dikunci.'], 423);
        }

        $existingAnswer = SurveyAnswer::where('survey_id', $survey->id)
            ->where('question_id', $validated['question_id'])
            ->first();

        $noteToSave = $existingAnswer ? $existingAnswer->validator_note : null;
        $isRevised = $existingAnswer ? (bool) $existingAnswer->is_revised : false;

        if (!empty($noteToSave) && $existingAnswer && $existingAnswer->answer_value != $validated['answer_value']) {
            $isRevised = true;
        }

        SurveyAnswer::updateOrCreate(
            [
                'survey_id'   => $survey->id,
                'question_id' => $validated['question_id'],
            ],
            [
                'answer_value'   => $validated['answer_value'],
                'validator_note' => $noteToSave,
                'is_revised'     => $isRevised,
            ]
        );

        return response()->json([
            'saved' => true,
            'saved_at' => now()->format('H:i:s'),
        ]);
    }
}