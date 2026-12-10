<?php

namespace App\Http\Requests\Student;

use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;

class SaveAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->isSiswa();
    }

    public function rules(): array
    {
        return [
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'selected_option_id' => ['nullable', 'integer', 'exists:options,id'],
            'answer_text' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $attempt = $this->route('attempt');
            $questionId = $this->input('question_id');
            $question = Question::find($questionId);

            if (!$question || !$attempt) {
                return;
            }

            if ($question->quiz_id !== $attempt->quiz_id) {
                $v->errors()->add('question_id', 'Soal tidak termasuk dalam quiz ini.');
                return;
            }

            if ($question->isShortAnswer()) {
                if (empty(trim((string) $this->input('answer_text')))) {
                    // Boleh kosong untuk clear answer
                }
                if ($this->filled('selected_option_id')) {
                    $v->errors()->add('selected_option_id', 'Soal isian tidak menerima pilihan.');
                }
            } else {
                if (!$this->filled('selected_option_id')) {
                    return; // Clear answer boleh
                }
                $opt = \App\Models\Option::find($this->input('selected_option_id'));
                if (!$opt || $opt->question_id !== $question->id) {
                    $v->errors()->add('selected_option_id', 'Pilihan jawaban tidak valid untuk soal ini.');
                }
            }
        });
    }
}