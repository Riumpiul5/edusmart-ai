@extends('layouts.app')
@php $isEdit = $quiz->exists; @endphp

@section('title', ($isEdit ? 'Edit' : 'Buat') . ' Quiz')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $isEdit ? 'Edit Quiz' : 'Buat Quiz' }}</h1>
        <p class="edu-page-subtitle">
            <a href="{{ $isEdit ? route('guru.quizzes.show', $quiz) : route('guru.quizzes.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </p>
    </div>

    @if ($isEdit && $quiz->hasAttempts())
        <div class="alert alert-warning small">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            Quiz ini sudah memiliki attempt siswa. Perubahan pengaturan dapat mempengaruhi hasil siswa.
        </div>
    @endif

    <form method="POST"
          action="{{ $isEdit ? route('guru.quizzes.update', $quiz) : route('guru.quizzes.store') }}">
        @csrf @if ($isEdit) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="edu-card mb-3">
                    <div class="edu-card-header">
                        <h2 class="edu-card-title">
                            <i class="bi bi-info-circle me-1 text-primary"></i> Informasi Dasar
                        </h2>
                    </div>
                    <div class="edu-card-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Judul Quiz <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $quiz->title) }}"
                                   class="form-control @error('title') is-invalid @enderror"
                                   placeholder="Contoh: Ulangan Harian Aljabar" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select name="subject_id" id="subject-select"
                                        class="form-select @error('subject_id') is-invalid @enderror" required>
                                    <option value="">— Pilih —</option>
                                    @foreach ($subjects as $s)
                                        <option value="{{ $s->id }}" @selected(old('subject_id', $quiz->subject_id) == $s->id)>
                                            {{ $s->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Materi (Opsional)</label>
                                <select name="material_id" id="material-select"
                                        class="form-select @error('material_id') is-invalid @enderror">
                                    <option value="">— Tidak terkait materi tertentu —</option>
                                    @foreach ($materials as $m)
                                        <option value="{{ $m->id }}" data-subject="{{ $m->subject_id }}"
                                                @selected(old('material_id', $quiz->material_id) == $m->id)>
                                            {{ $m->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('material_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Deskripsi</label>
                            <textarea name="description" rows="2"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Deskripsi singkat quiz">{{ old('description', $quiz->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-0">
                            <label class="form-label small fw-semibold">Instruksi Pengerjaan</label>
                            <textarea name="instructions" rows="3"
                                      class="form-control @error('instructions') is-invalid @enderror"
                                      placeholder="Contoh: Baca setiap soal dengan teliti. Tidak diperbolehkan membuka tab lain.">{{ old('instructions', $quiz->instructions) }}</textarea>
                            @error('instructions') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="edu-card">
                    <div class="edu-card-header">
                        <h2 class="edu-card-title">
                            <i class="bi bi-gear me-1 text-primary"></i> Pengaturan Pengerjaan
                        </h2>
                    </div>
                    <div class="edu-card-body">
                        <div class="row g-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-semibold">Durasi (menit) <span class="text-danger">*</span></label>
                                <input type="number" name="duration_minutes" min="1" max="480"
                                       value="{{ old('duration_minutes', $quiz->duration_minutes ?? 30) }}"
                                       class="form-control @error('duration_minutes') is-invalid @enderror" required>
                                @error('duration_minutes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-semibold">KKM <span class="text-danger">*</span></label>
                                <input type="number" name="kkm" min="0" max="100"
                                       value="{{ old('kkm', $quiz->kkm ?? 75) }}"
                                       class="form-control @error('kkm') is-invalid @enderror" required>
                                @error('kkm') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-semibold">Maks. Percobaan <span class="text-danger">*</span></label>
                                <input type="number" name="max_attempts" min="1" max="10"
                                       value="{{ old('max_attempts', $quiz->max_attempts ?? 1) }}"
                                       class="form-control @error('max_attempts') is-invalid @enderror" required>
                                @error('max_attempts') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Mulai <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="start_at"
                                       value="{{ old('start_at', optional($quiz->start_at)->format('Y-m-d\TH:i')) }}"
                                       class="form-control @error('start_at') is-invalid @enderror" required>
                                @error('start_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Batas Waktu <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="end_at"
                                       value="{{ old('end_at', optional($quiz->end_at)->format('Y-m-d\TH:i')) }}"
                                       class="form-control @error('end_at') is-invalid @enderror" required>
                                @error('end_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tampilkan Pembahasan Setelah</label>
                            <input type="datetime-local" name="show_answers_after"
                                   value="{{ old('show_answers_after', optional($quiz->show_answers_after)->format('Y-m-d\TH:i')) }}"
                                   class="form-control @error('show_answers_after') is-invalid @enderror">
                            <div class="form-text small">Kosongkan jika pembahasan tidak ditampilkan ke siswa.</div>
                            @error('show_answers_after') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <hr class="my-3">

                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" name="shuffle_questions" value="1" id="shuffle_questions"
                                   class="form-check-input" {{ old('shuffle_questions', $quiz->shuffle_questions) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="shuffle_questions">Acak urutan soal</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" name="shuffle_options" value="1" id="shuffle_options"
                                   class="form-check-input" {{ old('shuffle_options', $quiz->shuffle_options) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="shuffle_options">Acak urutan pilihan jawaban (PG & B/S)</label>
                        </div>
                        <div class="form-check form-switch">
                            <input type="checkbox" name="show_result_immediately" value="1" id="show_result_immediately"
                                   class="form-check-input" {{ old('show_result_immediately', $quiz->show_result_immediately) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="show_result_immediately">Tampilkan nilai langsung setelah submit</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-end gap-2">
            <a href="{{ $isEdit ? route('guru.quizzes.show', $quiz) : route('guru.quizzes.index') }}"
               class="btn btn-outline-secondary">Batal</a>
            <button class="btn btn-edu-primary">
                <i class="bi bi-save me-1"></i> {{ $isEdit ? 'Perbarui Quiz' : 'Buat Quiz' }}
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    const subjectSelect = document.getElementById('subject-select');
    const materialSelect = document.getElementById('material-select');

    function filterMaterials() {
        const sid = subjectSelect.value;
        let firstVisible = null;
        materialSelect.querySelectorAll('option[data-subject]').forEach(opt => {
            const match = !sid || opt.dataset.subject === sid;
            opt.style.display = match ? '' : 'none';
            opt.disabled = !match;
            if (opt.selected && !match) materialSelect.value = '';
            if (match && firstVisible === null) firstVisible = opt;
        });
    }

    subjectSelect.addEventListener('change', filterMaterials);
    filterMaterials();
})();
</script>
@endpush