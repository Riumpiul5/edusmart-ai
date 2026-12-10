@extends('layouts.app')
@php $isEdit = $question->exists; @endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Soal Quiz')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $isEdit ? 'Edit' : 'Tambah' }} Soal Quiz</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('guru.quizzes.show', $quiz) }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke quiz "{{ $quiz->title }}"
            </a>
        </p>
    </div>

    @php
        $existingOptions = old('options')
            ? collect(old('options'))->pluck('text')->toArray()
            : ($question->options->pluck('option_text')->toArray() ?: ['', '', '', '']);
        if (count($existingOptions) < 4) {
            $existingOptions = array_pad($existingOptions, 4, '');
        }

        $existingCorrectIndex = old('correct_index');
        if ($existingCorrectIndex === null && $question->exists) {
            $existingCorrectIndex = $question->options->search(fn ($o) => $o->is_correct);
        }

        $existingCorrectTf = old('correct_tf');
        if ($existingCorrectTf === null && $question->exists) {
            $correctOpt = $question->options->firstWhere('is_correct', true);
            $existingCorrectTf = ($correctOpt?->option_text ?? '') === 'Benar' ? '1' : '0';
        }
    @endphp

    <form method="POST"
          action="{{ $isEdit
              ? route('guru.quizzes.questions.update', [$quiz, $question])
              : route('guru.quizzes.questions.store', $quiz) }}">
        @csrf @if ($isEdit) @method('PUT') @endif

        <div class="row">
            <div class="col-lg-9">
                <div class="edu-card">
                    <div class="edu-card-body">

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold">Tipe Soal <span class="text-danger">*</span></label>
                                <select name="type" id="type-select"
                                        class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="multiple_choice" @selected(old('type', $question->type) === 'multiple_choice')>Pilihan Ganda</option>
                                    <option value="true_false" @selected(old('type', $question->type) === 'true_false')>Benar/Salah</option>
                                    <option value="short_answer" @selected(old('type', $question->type) === 'short_answer')>Isian Singkat</option>
                                </select>
                                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Bobot <span class="text-danger">*</span></label>
                                <input type="number" name="weight" min="1" max="100"
                                       value="{{ old('weight', $question->weight ?? 1) }}"
                                       class="form-control @error('weight') is-invalid @enderror" required>
                                @error('weight') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea name="question_text" rows="3"
                                      class="form-control @error('question_text') is-invalid @enderror"
                                      placeholder="Tuliskan pertanyaan..." required>{{ old('question_text', $question->question_text) }}</textarea>
                            @error('question_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Multiple Choice --}}
                        <div id="mc-section" style="display:none;">
                            <label class="form-label small fw-semibold">Pilihan Jawaban <span class="text-danger">*</span></label>
                            <div class="small text-muted mb-2">Pilih radio di kanan untuk menandai jawaban benar.</div>
                            @foreach (['A', 'B', 'C', 'D'] as $i => $label)
                                <div class="input-group mb-2">
                                    <span class="input-group-text" style="width:44px;">{{ $label }}</span>
                                    <input type="text" name="options[{{ $i }}][text]"
                                           value="{{ $existingOptions[$i] ?? '' }}"
                                           class="form-control @error("options.{$i}.text") is-invalid @enderror"
                                           placeholder="Pilihan {{ $label }}">
                                    <span class="input-group-text">
                                        <input type="radio" name="correct_index" value="{{ $i }}"
                                               @checked((string) $existingCorrectIndex === (string) $i)>
                                    </span>
                                </div>
                                @error("options.{$i}.text") <div class="text-danger small">{{ $message }}</div> @enderror
                            @endforeach
                            @error('correct_index') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        {{-- True/False --}}
                        <div id="tf-section" style="display:none;">
                            <label class="form-label small fw-semibold">Jawaban Benar <span class="text-danger">*</span></label>
                            <select name="correct_tf" class="form-select @error('correct_tf') is-invalid @enderror">
                                <option value="1" @selected((string) $existingCorrectTf === '1')>Benar</option>
                                <option value="0" @selected((string) $existingCorrectTf === '0')>Salah</option>
                            </select>
                            @error('correct_tf') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Short Answer --}}
                        <div id="sa-section" style="display:none;">
                            <label class="form-label small fw-semibold">Jawaban Benar <span class="text-danger">*</span></label>
                            <input type="text" name="correct_answer_text"
                                   value="{{ old('correct_answer_text', $question->correct_answer_text) }}"
                                   class="form-control @error('correct_answer_text') is-invalid @enderror"
                                   placeholder="Jawaban yang diharapkan">
                            <div class="form-text small">Mengabaikan huruf besar/kecil dan spasi berlebih.</div>
                            @error('correct_answer_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        @unless ($isEdit)
                            <hr class="my-3">
                            <div class="form-check">
                                <input type="checkbox" name="save_to_bank" value="1" id="save_to_bank"
                                       class="form-check-input" checked>
                                <label class="form-check-label small" for="save_to_bank">
                                    Simpan juga ke <strong>Bank Soal</strong> untuk digunakan kembali.
                                </label>
                            </div>
                        @endunless
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-end gap-2">
            <a href="{{ route('guru.quizzes.show', $quiz) }}" class="btn btn-outline-secondary">Batal</a>
            <button class="btn btn-edu-primary">
                <i class="bi bi-save me-1"></i> {{ $isEdit ? 'Perbarui' : 'Simpan' }}
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    const typeSelect = document.getElementById('type-select');
    function toggle() {
        const v = typeSelect.value;
        document.getElementById('mc-section').style.display = v === 'multiple_choice' ? 'block' : 'none';
        document.getElementById('tf-section').style.display = v === 'true_false' ? 'block' : 'none';
        document.getElementById('sa-section').style.display = v === 'short_answer' ? 'block' : 'none';
    }
    typeSelect.addEventListener('change', toggle);
    toggle();
})();
</script>
@endpush