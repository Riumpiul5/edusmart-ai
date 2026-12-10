@extends('layouts.app')

@section('title', $material->title)

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $material->title }}</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('guru.materials.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar materi
            </a>
        </p>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="edu-card">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-file-text me-1 text-primary"></i> Isi Materi
                    </h2>
                    @if ($material->is_published)
                        <span class="badge bg-success-subtle text-success-emphasis">Publik</span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary-emphasis">Draft</span>
                    @endif
                </div>
                <div class="edu-card-body" style="line-height:1.8;">
                    {!! nl2br(e($material->content)) !!}
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="edu-card mb-3">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-info-circle me-1 text-primary"></i> Informasi
                    </h2>
                </div>
                <div class="edu-card-body small">
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted">Mapel</dt>
                        <dd class="col-7">{{ $material->subject->name ?? '—' }}</dd>
                        <dt class="col-5 text-muted">Guru</dt>
                        <dd class="col-7">{{ $material->teacher->name ?? '—' }}</dd>
                        <dt class="col-5 text-muted">Dibuat</dt>
                        <dd class="col-7">{{ $material->created_at->format('d M Y H:i') }}</dd>
                        @if ($material->published_at)
                            <dt class="col-5 text-muted">Dipublikasikan</dt>
                            <dd class="col-7">{{ $material->published_at->format('d M Y H:i') }}</dd>
                        @endif
                        <dt class="col-5 text-muted">Deskripsi</dt>
                        <dd class="col-7">{{ $material->description ?: '—' }}</dd>
                    </dl>
                </div>
            </div>

            @if ($material->hasFile())
                <div class="edu-card">
                    <div class="edu-card-header">
                        <h2 class="edu-card-title">
                            <i class="bi bi-paperclip me-1 text-primary"></i> File Pendukung
                        </h2>
                    </div>
                    <div class="edu-card-body small">
                        <div class="mb-2">{{ $material->file_original_name }}</div>
                        <div class="text-muted mb-3">{{ $material->file_size_for_humans }}</div>
                        <a href="{{ route('materials.download', $material) }}" class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-download me-1"></i> Unduh File
                        </a>
                    </div>
                </div>
            @endif

            <div class="mt-3">
                <a href="{{ route('guru.materials.edit', $material) }}" class="btn btn-edu-primary w-100">
                    <i class="bi bi-pencil me-1"></i> Edit Materi
                </a>
            </div>
        </div>
    </div>
@endsection