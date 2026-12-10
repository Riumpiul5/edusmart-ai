@extends('layouts.app')

@section('title', $material->title)

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $material->title }}</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('siswa.materials.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar materi
            </a>
        </p>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="edu-card">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-book me-1 text-primary"></i>
                        {{ $material->subject->name }}
                    </h2>
                    @if ($progress && $progress->is_completed)
                        <span class="badge bg-success-subtle text-success-emphasis">
                            <i class="bi bi-check-circle-fill me-1"></i> Selesai
                        </span>
                    @endif
                </div>
                <div class="edu-card-body" style="line-height:1.9;">
                    @if ($material->description)
                        <p class="text-muted fst-italic">{{ $material->description }}</p>
                        <hr>
                    @endif
                    <div>{!! nl2br(e($material->content)) !!}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="edu-card mb-3">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-info-circle me-1 text-primary"></i> Detail
                    </h2>
                </div>
                <div class="edu-card-body small">
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted">Guru</dt>
                        <dd class="col-7">{{ $material->teacher->name ?? '—' }}</dd>
                        <dt class="col-5 text-muted">Dipublikasikan</dt>
                        <dd class="col-7">{{ $material->published_at?->format('d M Y') ?? '—' }}</dd>
                    </dl>
                </div>
            </div>

            @if ($material->hasFile())
                <div class="edu-card mb-3">
                    <div class="edu-card-header">
                        <h2 class="edu-card-title">
                            <i class="bi bi-paperclip me-1 text-primary"></i> File Pendukung
                        </h2>
                    </div>
                    <div class="edu-card-body small">
                        <div class="mb-1 fw-semibold text-truncate" title="{{ $material->file_original_name }}">
                            {{ $material->file_original_name }}
                        </div>
                        <div class="text-muted mb-3">{{ $material->file_size_for_humans }}</div>
                        <a href="{{ route('materials.download', $material) }}" class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-download me-1"></i> Unduh File
                        </a>
                    </div>
                </div>
            @endif

            @unless ($progress && $progress->is_completed)
                <form method="POST" action="{{ route('siswa.materials.complete', $material) }}">
                    @csrf
                    <button class="btn btn-edu-primary w-100">
                        <i class="bi bi-check-circle me-1"></i> Tandai Selesai
                    </button>
                </form>
            @else
                <div class="alert alert-success small mb-0">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Anda menyelesaikan materi ini pada
                    {{ $progress->completed_at?->format('d M Y H:i') }}.
                </div>
            @endunless
        </div>
    </div>
@endsection