@extends('layouts.app')
@php $isEdit = $class->exists; @endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Kelas')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $isEdit ? 'Edit' : 'Tambah' }} Kelas</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('admin.classes.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="edu-card">
                <div class="edu-card-body">
                    <form method="POST"
                          action="{{ $isEdit ? route('admin.classes.update', $class) : route('admin.classes.store') }}">
                        @csrf @if ($isEdit) @method('PUT') @endif

                        <div class="row g-3">
                            <div class="col-md-8 mb-3">
                                <label class="form-label small fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $class->name) }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="X RPL 1" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-semibold">Tingkat <span class="text-danger">*</span></label>
                                <select name="level" class="form-select @error('level') is-invalid @enderror" required>
                                    @foreach (['X', 'XI', 'XII'] as $lv)
                                        <option value="{{ $lv }}" @selected(old('level', $class->level) === $lv)>{{ $lv }}</option>
                                    @endforeach
                                </select>
                                @error('level') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Jurusan <span class="text-danger">*</span></label>
                                <select name="major_id" class="form-select @error('major_id') is-invalid @enderror" required>
                                    <option value="">— Pilih —</option>
                                    @foreach ($majors as $m)
                                        <option value="{{ $m->id }}" @selected(old('major_id', $class->major_id) == $m->id)>
                                            {{ $m->name }} ({{ $m->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('major_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Tahun Ajaran <span class="text-danger">*</span></label>
                                <select name="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror" required>
                                    <option value="">— Pilih —</option>
                                    @foreach ($years as $y)
                                        <option value="{{ $y->id }}" @selected(old('academic_year_id', $class->academic_year_id) == $y->id)>
                                            {{ $y->name }} — {{ $y->semester }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('academic_year_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Wali Kelas</label>
                            <select name="homeroom_teacher_id" class="form-select @error('homeroom_teacher_id') is-invalid @enderror">
                                <option value="">— Belum ditentukan —</option>
                                @foreach ($teachers as $t)
                                    <option value="{{ $t->id }}" @selected(old('homeroom_teacher_id', $class->homeroom_teacher_id) == $t->id)>
                                        {{ $t->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('homeroom_teacher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-secondary">Batal</a>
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