<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()?->role === 'admin';
    }

    public function rules(): array
    {
        $subject = $this->route('subject');

        return [
            'name' => ['required', 'string', 'max:100'],
            'code' => [
                'required', 'string', 'max:30',
                Rule::unique('subjects', 'code')
                    ->where(fn ($q) => $q->where('academic_year_id', $this->input('academic_year_id')))
                    ->ignore($subject?->id),
            ],
            'description' => ['nullable', 'string'],
            'teacher_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'guru'),
            ],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'class_ids' => ['nullable', 'array'],
            'class_ids.*' => ['integer', 'exists:classes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama mata pelajaran wajib diisi.',
            'code.required' => 'Kode mata pelajaran wajib diisi.',
            'code.unique' => 'Kode mapel sudah digunakan di tahun ajaran ini.',
            'teacher_id.required' => 'Guru pengampu wajib dipilih.',
            'teacher_id.exists' => 'Guru pengampu harus berperan sebagai guru.',
            'academic_year_id.required' => 'Tahun ajaran wajib dipilih.',
        ];
    }
}