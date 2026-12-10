@extends('layouts.app')

@section('title', 'Pengaturan Aplikasi')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Pengaturan Aplikasi</h1>
        <p class="edu-page-subtitle">Konfigurasi identitas sekolah dan nilai default.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="edu-card">
                <div class="edu-card-body">
                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Aplikasi</label>
                            <input type="text" name="app_name" value="{{ old('app_name', $settings['app_name'] ?? 'EduSmart AI') }}" class="form-control @error('app_name') is-invalid @enderror" required>
                            @error('app_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Sekolah</label>
                            <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name'] ?? 'SMK Negeri 1') }}" class="form-control @error('school_name') is-invalid @enderror" required>
                            @error('school_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">KKM Default</label>
                            <input type="number" name="default_kkm" value="{{ old('default_kkm', $settings['default_kkm'] ?? 75) }}" min="0" max="100" class="form-control @error('default_kkm') is-invalid @enderror" required>
                            <div class="form-text small">Digunakan sebagai nilai awal saat guru membuat quiz baru.</div>
                            @error('default_kkm') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button class="btn btn-edu-primary">
                            <i class="bi bi-save me-1"></i> Simpan Pengaturan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection