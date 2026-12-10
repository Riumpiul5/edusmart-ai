<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class AcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();

        return Auth::check() && $user && method_exists($user, 'isAdmin') && $user->isAdmin();
    }

    public function rules(): array
    {
        $year = $this->route('year');

        return [
            'name' => [
                'required', 'string', 'max:20',
                Rule::unique('academic_years', 'name')
                    ->where(fn ($q) => $q->where('semester', $this->input('semester')))
                    ->ignore($year?->id),
            ],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama tahun ajaran wajib diisi.',
            'name.unique' => 'Tahun ajaran dengan semester tersebut sudah ada.',
            'semester.required' => 'Semester wajib dipilih.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ];
    }
}