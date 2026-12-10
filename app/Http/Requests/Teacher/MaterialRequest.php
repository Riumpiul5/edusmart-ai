<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MaterialRequest extends FormRequest
{

    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role === 'guru';
    }

    public function rules(): array
    {
        return [
            'subject_id' => [
                'required',
                Rule::exists('subjects', 'id')->where('teacher_id', Auth::id()),
            ],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'file' => [
                'nullable', 'file', 'max:10240', // 10 MB
                'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png',
            ],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject_id.required' => 'Mata pelajaran wajib dipilih.',
            'subject_id.exists' => 'Mata pelajaran tidak valid atau bukan milik Anda.',
            'title.required' => 'Judul materi wajib diisi.',
            'content.required' => 'Isi materi wajib diisi.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'file.mimes' => 'Format file harus PDF, DOCX, PPTX, atau gambar (JPG/PNG).',
        ];
    }
}