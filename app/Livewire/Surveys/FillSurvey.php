<?php

namespace App\Livewire\Surveys;

use App\Models\Survey;
use App\Models\SurveyAnswer;
use App\Models\SurveyResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Form Kuesioner & Survei Mahasiswa - Kataloka')]
class FillSurvey extends Component
{
    public Survey $survey;

    public array $answers = []; // question_id => answer

    public string $additionalFeedback = '';

    public bool $hasSubmitted = false;

    public function mount(Survey $survey)
    {
        $this->survey = $survey->load('questions');

        if (Auth::check()) {
            $this->hasSubmitted = $this->survey->isCompletedBy(Auth::user());
        }

        // Inisialisasi jawaban default kosong untuk tiap pertanyaan
        foreach ($this->survey->questions as $question) {
            $this->answers[$question->id] = '';
        }
    }

    public function submitSurvey()
    {
        if (! Auth::check()) {
            session()->flash('error', 'Silakan masuk terlebih dahulu untuk mengisi kuesioner.');

            return $this->redirect(route('login'), navigate: true);
        }

        $survey = Survey::with('questions')->findOrFail($this->survey->getKey());
        $this->survey = $survey;

        if (! $survey->is_active) {
            session()->flash('error', 'Maaf, survei ini telah ditutup.');

            return;
        }

        $userId = Auth::id();

        // Cek jika sudah pernah mengisi
        if ($survey->isCompletedBy(Auth::user())) {
            session()->flash('info', 'Anda sudah pernah mengisi survei ini sebelumnya.');
            $this->hasSubmitted = true;

            return;
        }

        $rules = [
            'answers' => ['required', 'array', 'size:'.$survey->questions->count()],
            'additionalFeedback' => ['nullable', 'string', 'max:2000'],
        ];
        $messages = [];
        foreach ($survey->questions as $question) {
            $rules["answers.{$question->id}"] = [
                'required',
                'string',
                Rule::in(array_map('strval', $question->getAvailableOptions())),
            ];
            $messages["answers.{$question->id}.required"] = 'Pertanyaan "'.$question->question.'" wajib dijawab.';
            $messages["answers.{$question->id}.in"] = 'Pilih jawaban yang tersedia untuk pertanyaan "'.$question->question.'".';
        }

        $this->validate($rules, $messages);

        DB::transaction(function () use ($survey, $userId): void {
            $response = SurveyResponse::create([
                'survey_id' => $survey->id,
                'user_id' => $userId,
                'additional_feedback' => trim($this->additionalFeedback),
            ]);

            foreach ($survey->questions as $question) {
                $answer = (string) $this->answers[$question->id];
                $options = array_map('strval', $question->getAvailableOptions());
                $score = array_search($answer, $options, true);

                SurveyAnswer::create([
                    'survey_response_id' => $response->id,
                    'survey_question_id' => $question->id,
                    'answer' => $answer,
                    'score' => $score === false ? null : $score + 1,
                ]);
            }
        });

        $this->hasSubmitted = true;
        session()->flash('success', 'Terima kasih banyak! Tanggapan kuesioner Anda berhasil disimpan.');
    }

    public function render()
    {
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';

        return view('livewire.surveys.fill-survey', [
            'survey' => $this->survey,
            'totalResponses' => $this->survey->responses()->count(),
            'averageScore' => $isAdmin ? $this->survey->average_score : null,
            'isAdmin' => $isAdmin,
        ]);
    }
}
