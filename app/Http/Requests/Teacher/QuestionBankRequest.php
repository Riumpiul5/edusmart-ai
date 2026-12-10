<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class QuestionBankRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if (method_exists($user, 'isGuru')) {
            return $user->isGuru();
        }

        return $user->role === 'guru';
    }


    public function rules(): array
    {
        $rules = [
            'subject_id' => [
                'nullable',
                Rule::exists('subjects')->where('teacher_id', Auth::id()),
            ],
            'type' => ['required', 'in:multiple_choice,true_false,short_answer'],
            'question_text' => ['required', 'string'],
            'weight' => ['required', 'integer', 'min:1', 'max:100'],
            'tags' => ['nullable', 'string', 'max:255'],
        ];

        $type = $this->input('type');

        if ($type === 'multiple_choice') {
            $rules['options'] = ['required', 'array', 'size:4'];
            $rules['options.*.text'] = ['required', 'string', 'max:500'];
            $rules['correct_index'] = ['required', 'integer', 'in:0,1,2,3'];
        }

        if ($type === 'true_false') {
            $rules['correct_tf'] = ['required', 'in:0,1'];
        }

        if ($type === 'short_answer') {
            $rules['correct_answer_text'] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Tipe soal wajib dipilih.',
            'question_text.required' => 'Pertanyaan wajib diisi.',
            'weight.required' => 'Bobot soal wajib diisi.',
            'options.size' => 'Soal pilihan ganda harus memiliki tepat 4 pilihan.',
            'options.*.text.required' => 'Semua pilihan jawaban wajib diisi.',
            'correct_index.required' => 'Kunci jawaban wajib dipilih.',
            'correct_tf.required' => 'Jawaban benar wajib dipilih.',
            'correct_answer_text.required' => 'Jawaban benar wajib diisi untuk soal isian.',
        ];
    }
}