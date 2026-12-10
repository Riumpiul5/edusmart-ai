@extends('layouts.app')
@php $isEdit = $year->exists; @endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Tahun Ajaran')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $isEdit ? 'Edit' : 'Tambah' }} Tahun Ajaran</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('admin.years.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="edu-card">
                <div class="edu-card-body">
                    <form method="POST"
                          action="{{ $isEdit ? route('admin.years.update', $year) : route('admin.years.store') }}">
                        @csrf @if ($isEdit) @method('PUT') @endif

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Tahun Ajaran <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $year->name) }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="2024/2025" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Semester <span class="text-danger">*</span></label>
                                <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                                    <option value="">— Pilih —</option>
                                    @foreach (['Ganjil', 'Genap'] as $sem)
                                        <option value="{{ $sem }}" @selected(old('semester', $year->semester) === $sem)>{{ $sem }}</option>
                                    @endforeach
                                </select>
                                @error('semester') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="start_date"
                                       value="{{ old('start_date', optional($year->start_date)->format('Y-m-d')) }}"
                                       class="form-control @error('start_date') is-invalid @enderror" required>
                                @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date" name="end_date"
                                       value="{{ old('end_date', optional($year->end_date)->format('Y-m-d')) }}"
                                       class="form-control @error('end_date') is-invalid @enderror" required>
                                @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   class="form-check-input" {{ old('is_active', $year->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_active">
                                Jadikan tahun ajaran aktif
                                <span class="text-muted">(tahun ajaran aktif lain otomatis dinonaktifkan)</span>
                            </label>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.years.index') }}" class="btn btn-outline-secondary">Batal</a>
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