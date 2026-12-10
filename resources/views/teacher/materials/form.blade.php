@extends('layouts.app')
@php $isEdit = $material->exists; @endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Materi')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $isEdit ? 'Edit' : 'Tambah' }} Materi</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('guru.materials.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </p>
    </div>

    <div class="row">
        <div class="col-lg-9">
            <div class="edu-card">
                <div class="edu-card-body">
                    <form method="POST"
                          action="{{ $isEdit ? route('guru.materials.update', $material) : route('guru.materials.store') }}"
                          enctype="multipart/form-data">
                        @csrf @if ($isEdit) @method('PUT') @endif

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select name="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                                    <option value="">— Pilih —</option>
                                    @foreach ($subjects as $s)
                                        <option value="{{ $s->id }}" @selected(old('subject_id', $material->subject_id) == $s->id)>
                                            {{ $s->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Judul Materi <span class="text-danger">*</span></label>
                                <input type="text" name="title" value="{{ old('title', $material->title) }}"
                                       class="form-control @error('title') is-invalid @enderror"
                                       placeholder="Contoh: Pengenalan Aljabar" required>
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Deskripsi Singkat</label>
                            <textarea name="description" rows="2"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Ringkasan materi (opsional)">{{ old('description', $material->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Isi Materi <span class="text-danger">*</span></label>
                            <textarea name="content" rows="12"
                                      class="form-control @error('content') is-invalid @enderror"
                                      placeholder="Tuliskan isi materi di sini..."
                                      required>{{ old('content', $material->content) }}</textarea>
                            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text small">Gunakan teks biasa; baris baru akan dipertahankan saat ditampilkan.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">File Pendukung</label>
                            @if ($material->hasFile())
                                <div class="mb-2 small text-muted">
                                    <i class="bi bi-paperclip"></i>
                                    File saat ini: <strong>{{ $material->file_original_name }}</strong>
                                    ({{ $material->file_size_for_humans }}).
                                    Upload file baru untuk menggantinya.
                                </div>
                            @endif
                            <input type="file" name="file"
                                   class="form-control @error('file') is-invalid @enderror"
                                   accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png">
                            @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text small">
                                Format: PDF, DOC/DOCX, PPT/PPTX, JPG/PNG. Maksimal 10 MB.
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input type="checkbox" name="is_published" id="is_published" value="1"
                                   class="form-check-input"
                                   {{ old('is_published', $material->is_published) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_published">
                                Publikasikan sekarang (siswa dapat melihat)
                            </label>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('guru.materials.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button class="btn btn-edu-primary">
                                <i class="bi bi-save me-1"></i> {{ $isEdit ? 'Perbarui' : 'Simpan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection