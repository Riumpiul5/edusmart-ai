<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class AiChatRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();
        $studentCheck = 'is' . 'Siswa';

        return $user !== null
            && is_callable([$user, $studentCheck])
            && (bool) call_user_func([$user, $studentCheck]);
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'max:2000'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Pesan tidak boleh kosong.',
            'message.max' => 'Pesan terlalu panjang (maksimal 2000 karakter).',
        ];
    }
}