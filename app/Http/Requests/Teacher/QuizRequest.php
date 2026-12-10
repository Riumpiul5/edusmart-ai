<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class QuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if (method_exists($user, 'isGuru')) {
            return $user->isGuru() === true;
        }

        if (method_exists($user, 'hasRole')) {
            return $user->hasRole('guru');
        }

        return in_array($user->role ?? null, ['guru', 'teacher'], true);
    }

    public function rules(): array
    {
        return [
            'subject_id' => [
                'required',
                Rule::exists('subjects', 'id')->where('teacher_id', Auth::id()),
            ],
            'material_id' => ['nullable', 'exists:materials,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:480'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:10'],
            'shuffle_questions' => ['nullable', 'boolean'],
            'shuffle_options' => ['nullable', 'boolean'],
            'show_result_immediately' => ['nullable', 'boolean'],
            'show_answers_after' => ['nullable', 'date'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            // material_id harus milik subject_id yang sama
            if ($this->filled('material_id') && $this->filled('subject_id')) {
                $ok = \App\Models\Material::where('id', $this->input('material_id'))
                    ->where('subject_id', $this->input('subject_id'))
                    ->exists();

                if (! $ok) {
                    $v->errors()->add('material_id', 'Materi yang dipilih tidak sesuai dengan mata pelajaran.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'subject_id.required' => 'Mata pelajaran wajib dipilih.',
            'subject_id.exists' => 'Mata pelajaran tidak valid atau bukan milik Anda.',
            'title.required' => 'Judul quiz wajib diisi.',
            'duration_minutes.required' => 'Durasi wajib diisi.',
            'duration_minutes.min' => 'Durasi minimal 1 menit.',
            'duration_minutes.max' => 'Durasi maksimal 480 menit (8 jam).',
            'start_at.required' => 'Waktu mulai wajib diisi.',
            'end_at.required' => 'Batas waktu wajib diisi.',
            'end_at.after' => 'Batas waktu harus setelah waktu mulai.',
            'kkm.required' => 'KKM wajib diisi.',
            'kkm.min' => 'KKM minimal 0.',
            'kkm.max' => 'KKM maksimal 100.',
            'max_attempts.required' => 'Jumlah percobaan wajib diisi.',
            'max_attempts.min' => 'Minimal 1 percobaan.',
            'max_attempts.max' => 'Maksimal 10 percobaan.',
        ];
    }
}