@extends('layouts.app')
@php $isEdit = $bank->exists; @endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Soal Bank')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $isEdit ? 'Edit' : 'Tambah' }} Soal Bank</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('guru.question-banks.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </p>
    </div>

    <form method="POST"
          action="{{ $isEdit ? route('guru.question-banks.update', $bank) : route('guru.question-banks.store') }}">
        @csrf @if ($isEdit) @method('PUT') @endif

        <div class="row">
            <div class="col-lg-9">
                <div class="edu-card">
                    <div class="edu-card-body">
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Mata Pelajaran</label>
                                <select name="subject_id" class="form-select @error('subject_id') is-invalid @enderror">
                                    <option value="">— Opsional —</option>
                                    @foreach ($subjects as $s)
                                        <option value="{{ $s->id }}" @selected(old('subject_id', $bank->subject_id) == $s->id)>
                                            {{ $s->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-semibold">Tipe Soal <span class="text-danger">*</span></label>
                                <select name="type" id="type-select" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="multiple_choice" @selected(old('type', $bank->type) === 'multiple_choice')>Pilihan Ganda</option>
                                    <option value="true_false" @selected(old('type', $bank->type) === 'true_false')>Benar/Salah</option>
                                    <option value="short_answer" @selected(old('type', $bank->type) === 'short_answer')>Isian Singkat</option>
                                </select>
                                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label small fw-semibold">Bobot <span class="text-danger">*</span></label>
                                <input type="number" name="weight" min="1" max="100"
                                       value="{{ old('weight', $bank->weight ?? 1) }}"
                                       class="form-control @error('weight') is-invalid @enderror" required>
                                @error('weight') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea name="question_text" rows="3"
                                      class="form-control @error('question_text') is-invalid @enderror"
                                      placeholder="Tuliskan pertanyaan..." required>{{ old('question_text', $bank->question_text) }}</textarea>
                            @error('question_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        @php
                            $existingOptions = old('options')
                                ? collect(old('options'))->pluck('text')->toArray()
                                : ($bank->options ? collect($bank->options)->pluck('text')->toArray() : ['', '', '', '']);
                            if (count($existingOptions) < 4) {
                                $existingOptions = array_pad($existingOptions, 4, '');
                            }

                            $existingCorrectIndex = old('correct_index');
                            if ($existingCorrectIndex === null && $bank->options) {
                                $existingCorrectIndex = collect($bank->options)->search(fn ($o) => !empty($o['is_correct']));
                            }

                            $existingCorrectTf = old('correct_tf');
                            if ($existingCorrectTf === null && $bank->options) {
                                $correctOpt = collect($bank->options)->firstWhere('is_correct', true);
                                $existingCorrectTf = ($correctOpt['text'] ?? '') === 'Benar' ? '1' : '0';
                            }
                        @endphp

                        {{-- Multiple Choice --}}
                        <div id="mc-section">
                            <label class="form-label small fw-semibold">Pilihan Jawaban <span class="text-danger">*</span></label>
                            <div class="small text-muted mb-2">Pilih radio di kiri untuk menandai jawaban benar.</div>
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
                                   value="{{ old('correct_answer_text', $bank->correct_answer_text) }}"
                                   class="form-control @error('correct_answer_text') is-invalid @enderror"
                                   placeholder="Jawaban yang diharapkan">
                            <div class="form-text small">Penilaian isian singkat mengabaikan huruf besar/kecil dan spasi berlebih.</div>
                            @error('correct_answer_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mt-3">
                            <label class="form-label small fw-semibold">Tag (opsional)</label>
                            <input type="text" name="tags" value="{{ old('tags', $bank->tags) }}"
                                   class="form-control @error('tags') is-invalid @enderror"
                                   placeholder="Contoh: aljabar, persamaan, mudah">
                            @error('tags') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-end gap-2">
            <a href="{{ route('guru.question-banks.index') }}" class="btn btn-outline-secondary">Batal</a>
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