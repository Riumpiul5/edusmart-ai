@extends('layouts.app')
@php
    $isEdit = $subject->exists;
    $selectedClasses = old('class_ids', $subject->classes->pluck('id')->toArray());
@endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Mata Pelajaran')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $isEdit ? 'Edit' : 'Tambah' }} Mata Pelajaran</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('admin.subjects.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </p>
    </div>

    <form method="POST"
          action="{{ $isEdit ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}">
        @csrf @if ($isEdit) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="edu-card">
                    <div class="edu-card-body">
                        <div class="row g-3">
                            <div class="col-md-8 mb-3">
                                <label class="form-label small fw-semibold">Nama Mapel <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $subject->name) }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-semibold">Kode <span class="text-danger">*</span></label>
                                <input type="text" name="code" value="{{ old('code', $subject->code) }}"
                                       class="form-control @error('code') is-invalid @enderror"
                                       placeholder="MTK, BIN..." required>
                                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Guru Pengampu <span class="text-danger">*</span></label>
                                <select name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror" required>
                                    <option value="">— Pilih Guru —</option>
                                    @foreach ($teachers as $t)
                                        <option value="{{ $t->id }}" @selected(old('teacher_id', $subject->teacher_id) == $t->id)>{{ $t->name }}</option>
                                    @endforeach
                                </select>
                                @error('teacher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Tahun Ajaran <span class="text-danger">*</span></label>
                                <select name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror" required>
                                    <option value="">— Pilih —</option>
                                    @foreach ($years as $y)
                                        <option value="{{ $y->id }}" @selected(old('academic_year_id', $subject->academic_year_id) == $y->id)>
                                            {{ $y->name }} — {{ $y->semester }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('academic_year_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Deskripsi</label>
                            <textarea name="description" rows="3"
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $subject->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="edu-card">
                    <div class="edu-card-header">
                        <h2 class="edu-card-title">
                            <i class="bi bi-diagram-3 me-1 text-primary"></i> Kelas yang Mengikuti
                        </h2>
                    </div>
                    <div class="edu-card-body" style="max-height: 500px; overflow-y: auto;">
                        @forelse ($classes as $c)
                            <div class="form-check mb-2">
                                <input type="checkbox" name="class_ids[]" value="{{ $c->id }}"
                                       class="form-check-input" id="class-{{ $c->id }}"
                                       {{ in_array($c->id, $selectedClasses) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="class-{{ $c->id }}">
                                    {{ $c->name }}
                                    <span class="text-muted">— {{ $c->major->name ?? '-' }}</span>
                                </label>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Belum ada kelas. Tambahkan kelas terlebih dahulu.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-end gap-2">
            <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button class="btn btn-edu-primary">
                <i class="bi bi-save me-1"></i> {{ $isEdit ? 'Perbarui' : 'Simpan' }}
            </button>
        </div>
    </form>
@endsection