<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();

        return $user !== null && (
            (method_exists($user, 'isAdmin') && $user->isAdmin() === true)
            || $user->role === 'admin'
        );
    }

    public function rules(): array
    {
        $class = $this->route('class');

        return [
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('classes', 'name')
                    ->where(fn ($q) => $q->where('academic_year_id', $this->input('academic_year_id')))
                    ->ignore($class?->id),
            ],
            'level' => ['required', 'in:X,XI,XII'],
            'major_id' => ['required', 'exists:majors,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'homeroom_teacher_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'guru'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kelas wajib diisi.',
            'name.unique' => 'Nama kelas sudah ada di tahun ajaran ini.',
            'level.required' => 'Tingkat wajib dipilih.',
            'major_id.required' => 'Jurusan wajib dipilih.',
            'academic_year_id.required' => 'Tahun ajaran wajib dipilih.',
            'homeroom_teacher_id.exists' => 'Wali kelas harus berperan sebagai guru.',
        ];
    }
}