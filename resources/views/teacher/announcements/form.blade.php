@extends('layouts.app')

@section('title', 'Buat Pengumuman')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Buat Pengumuman</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('guru.announcements.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="edu-card">
                <div class="edu-card-body">
                    <form method="POST" action="{{ route('guru.announcements.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Judul Pengumuman <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required placeholder="Contoh: Persiapan Ujian Akhir Semester">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Khusus Kelas (Opsional)</label>
                                <select name="class_id" class="form-select @error('class_id') is-invalid @enderror">
                                    <option value="">— Semua Kelas —</option>
                                    @foreach($classes as $c)
                                        <option value="{{ $c->id }}" @selected(old('class_id') == $c->id)>{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                @error('class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Khusus Mapel (Opsional)</label>
                                <select name="subject_id" class="form-select @error('subject_id') is-invalid @enderror">
                                    <option value="">— Semua Mapel —</option>
                                    @foreach($subjects as $s)
                                        <option value="{{ $s->id }}" @selected(old('subject_id') == $s->id)>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                                @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Isi Pengumuman <span class="text-danger">*</span></label>
                            <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror" required placeholder="Tuliskan detail informasi di sini...">{{ old('content') }}</textarea>
                            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button class="btn btn-edu-primary">
                            <i class="bi bi-send me-1"></i> Terbitkan Pengumuman
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection