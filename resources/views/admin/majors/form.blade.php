@extends('layouts.app')
@php $isEdit = $major->exists; @endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Jurusan')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $isEdit ? 'Edit' : 'Tambah' }} Jurusan</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('admin.majors.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="edu-card">
                <div class="edu-card-body">
                    <form method="POST"
                          action="{{ $isEdit ? route('admin.majors.update', $major) : route('admin.majors.store') }}">
                        @csrf @if ($isEdit) @method('PUT') @endif

                        <div class="row g-3">
                            <div class="col-md-8 mb-3">
                                <label class="form-label small fw-semibold">Nama Jurusan <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $major->name) }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-semibold">Kode <span class="text-danger">*</span></label>
                                <input type="text" name="code" value="{{ old('code', $major->code) }}"
                                       class="form-control @error('code') is-invalid @enderror" required
                                       placeholder="RPL, TKJ, ...">
                                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Deskripsi</label>
                            <textarea name="description" rows="3"
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $major->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.majors.index') }}" class="btn btn-outline-secondary">Batal</a>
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