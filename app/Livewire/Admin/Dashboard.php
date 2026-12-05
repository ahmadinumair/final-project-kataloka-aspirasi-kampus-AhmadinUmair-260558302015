<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Feedback;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Dashboard Analitik & Statistik - Kataloka')]
class Dashboard extends Component
{
    use WithPagination;

    // State Form Buat Survei Baru
    public bool $showSurveyForm = false;

    public string $surveyTitle = '';

    public string $surveyDescription = '';

    public string $surveyTargetAudience = 'Seluruh Mahasiswa Aktif';

    public array $surveyQuestions = [];

    public function mount()
    {
        $this->authorizeAdmin();

        $this->initDefaultSurveyForm();
    }

    public function initDefaultSurveyForm()
    {
        $this->authorizeAdmin();

        $this->surveyTitle = '';
        $this->surveyDescription = '';
        $this->surveyTargetAudience = 'Seluruh Mahasiswa Aktif';
        $this->surveyQuestions = [
            [
                'question' => 'Bagaimana mutu pengajaran dan kejelasan materi dosen di kelas?',
                'type' => 'scale_1_5',
            ],
            [
                'question' => 'Seberapa puas Anda terhadap pengalaman belajar selama 3 bulan ini?',
                'type' => 'satisfaction_4',
            ],
        ];
    }

    public function openCreateSurveyForm()
    {
        $this->authorizeAdmin();

        $this->initDefaultSurveyForm();
        $this->showSurveyForm = true;
    }

    public function closeCreateSurveyForm()
    {
        $this->authorizeAdmin();

        $this->showSurveyForm = false;
    }

    public function addQuestion()
    {
        $this->authorizeAdmin();

        $this->surveyQuestions[] = [
            'question' => '',
            'type' => 'scale_1_5',
        ];
    }

    public function removeQuestion(int $index)
    {
        $this->authorizeAdmin();

        if (count($this->surveyQuestions) > 1) {
            unset($this->surveyQuestions[$index]);
            $this->surveyQuestions = array_values($this->surveyQuestions);
        }
    }

    /**
     * Admin Simpan Survei Baru
     */
    public function saveSurvey()
    {
        $this->authorizeAdmin();

        $this->validate([
            'surveyTitle' => 'required|min:5|max:200',
            'surveyDescription' => 'nullable|max:1000',
            'surveyQuestions' => 'required|array|min:1',
            'surveyQuestions.*.question' => 'required|min:5|max:255',
            'surveyQuestions.*.type' => 'required|in:scale_1_5,satisfaction_4,satisfaction_5',
        ], [
            'surveyTitle.required' => 'Judul survei wajib diisi.',
            'surveyTitle.min' => 'Judul survei minimal 5 karakter.',
            'surveyQuestions.*.question.required' => 'Kalimat pertanyaan kuesioner wajib diisi.',
            'surveyQuestions.*.question.min' => 'Pertanyaan minimal 5 karakter.',
        ]);

        DB::transaction(function (): void {
            $survey = Survey::create([
                'title' => trim($this->surveyTitle),
                'description' => trim($this->surveyDescription),
                'target_audience' => trim($this->surveyTargetAudience),
                'is_active' => true,
                'created_by' => Auth::id(),
            ]);

            foreach ($this->surveyQuestions as $index => $qData) {
                SurveyQuestion::create([
                    'survey_id' => $survey->id,
                    'question' => trim($qData['question']),
                    'type' => $qData['type'],
                    'order' => $index + 1,
                ]);
            }
        });

        $this->showSurveyForm = false;
        $this->initDefaultSurveyForm();
        $this->resetPage();
        session()->flash('success', 'Form survei kepuasan mahasiswa baru berhasil diterbitkan ke dashboard!');
    }

    /**
     * Admin Hapus Survei
     */
    public function deleteSurvey(int $surveyId)
    {
        $this->authorizeAdmin();

        $survey = Survey::find($surveyId);
        if ($survey) {
            $survey->delete();
            $this->resetPage();
            session()->flash('success', 'Form survei berhasil dihapus dari sistem.');
        }
    }

    /**
     * Admin Toggle Status Aktif Survei
     */
    public function toggleSurveyStatus(int $surveyId)
    {
        $this->authorizeAdmin();

        $survey = Survey::find($surveyId);
        if ($survey) {
            $survey->update(['is_active' => ! $survey->is_active]);
            $statusLabel = $survey->is_active ? 'diaktifkan kembali' : 'ditutup';
            session()->flash('success', "Status survei berhasil diubah menjadi: {$statusLabel}.");
        }
    }

    public function render()
    {
        $this->authorizeAdmin();

        // 1. Counter Metrics
        $feedbackMetrics = Feedback::query()
            ->selectRaw(
                'COUNT(*) AS total_feedbacks,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS pending_feedbacks,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS in_progress_feedbacks,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS resolved_feedbacks,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS rejected_feedbacks,
                SUM(CASE WHEN urgency IN (?, ?) AND status NOT IN (?, ?) THEN 1 ELSE 0 END) AS urgent_feedbacks',
                ['pending', 'in_progress', 'resolved', 'rejected', 'urgent', 'high', 'resolved', 'rejected']
            )
            ->first();

        $totalFeedbacks = (int) ($feedbackMetrics->total_feedbacks ?? 0);
        $pendingFeedbacks = (int) ($feedbackMetrics->pending_feedbacks ?? 0);
        $inProgressFeedbacks = (int) ($feedbackMetrics->in_progress_feedbacks ?? 0);
        $resolvedFeedbacks = (int) ($feedbackMetrics->resolved_feedbacks ?? 0);
        $urgentFeedbacks = (int) ($feedbackMetrics->urgent_feedbacks ?? 0);
        $totalUsers = User::where('role', 'student')->count();

        // 2. Data Statistik Kategori untuk Chart.js
        $categories = Category::withCount('feedbacks')->get();
        $categoryLabels = $categories->pluck('name')->toArray();
        $categoryCounts = $categories->pluck('feedbacks_count')->toArray();

        // 3. Data Statistik Status untuk Chart.js
        $statusLabels = ['Pending', 'Sedang Diproses', 'Selesai', 'Ditolak'];
        $statusCounts = [
            $pendingFeedbacks,
            $inProgressFeedbacks,
            $resolvedFeedbacks,
            (int) ($feedbackMetrics->rejected_feedbacks ?? 0),
        ];

        // 4. Aspirasi Mendesak Terbaru
        $recentUrgent = Feedback::with(['category', 'user'])
            ->whereIn('urgency', ['urgent', 'high'])
            ->whereNotIn('status', ['resolved', 'rejected'])
            ->latest()
            ->take(5)
            ->get();

        // 5. Data Survei Mahasiswa untuk Dashboard
        $surveys = Survey::with([
            'questions' => fn (HasMany $query) => $query->withCount('answers')->withAvg('answers', 'score'),
        ])
            ->withCount('responses')
            ->withAvg('answers', 'score')
            ->latest()
            ->paginate(5);

        return view('livewire.admin.dashboard', [
            'totalFeedbacks' => $totalFeedbacks,
            'pendingFeedbacks' => $pendingFeedbacks,
            'inProgressFeedbacks' => $inProgressFeedbacks,
            'resolvedFeedbacks' => $resolvedFeedbacks,
            'urgentFeedbacks' => $urgentFeedbacks,
            'totalUsers' => $totalUsers,
            'categoryLabels' => $categoryLabels,
            'categoryCounts' => $categoryCounts,
            'statusLabels' => $statusLabels,
            'statusCounts' => $statusCounts,
            'recentUrgent' => $recentUrgent,
            'surveys' => $surveys,
        ]);
    }

    private function authorizeAdmin(): void
    {
        abort_unless(Auth::user()?->role === 'admin', 403, 'Akses terbatas hanya untuk administrator.');
    }
}
