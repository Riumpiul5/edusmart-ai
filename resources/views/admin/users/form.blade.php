@extends('layouts.app')

@php $isEdit = $user->exists; @endphp

@section('title', ($isEdit ? 'Edit ' : 'Tambah ') . ucfirst($role))

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $isEdit ? 'Edit ' : 'Tambah ' }}{{ ucfirst($role) }}</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('admin.users.' . $role) }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
            </a>
        </p>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="edu-card">
                <div class="edu-card-body">
                    <form method="POST"
                          action="{{ $isEdit ? route('admin.users.update', [$role, $user->id]) : route('admin.users.store', $role) }}">
                        @csrf
                        @if ($isEdit) @method('PUT') @endif

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                       class="form-control @error('email') is-invalid @enderror" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">
                                    {{ $role === 'guru' ? 'NIP' : 'NIS' }} <span class="text-danger">*</span>
                                </label>
                                @if ($role === 'guru')
                                    <input type="text" name="nip" value="{{ old('nip', $user->nip) }}"
                                           class="form-control @error('nip') is-invalid @enderror" required>
                                    @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                @else
                                    <input type="text" name="nis" value="{{ old('nis', $user->nis) }}"
                                           class="form-control @error('nis') is-invalid @enderror" required>
                                    @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                @endif
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Telepon</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                       class="form-control @error('phone') is-invalid @enderror">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">
                                    Password {{ $isEdit ? '(opsional)' : '' }}
                                    @if (!$isEdit) <span class="text-danger">*</span> @endif
                                </label>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       {{ $isEdit ? '' : 'required' }}
                                       placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   class="form-check-input"
                                   {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_active">Akun aktif</label>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.users.' . $role) }}" class="btn btn-outline-secondary">Batal</a>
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