@extends('layouts.app')

@section('title', 'Materi Pembelajaran')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Materi Pembelajaran</h1>
        <p class="edu-page-subtitle">Materi dari mata pelajaran kelas Anda.</p>
    </div>

    {{-- Progress bar --}}
    <div class="edu-card mb-3">
        <div class="edu-card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <div class="fw-semibold">Progres Pembelajaran</div>
                    <div class="text-muted small">
                        {{ $completedCount }} dari {{ $totalAvailable }} materi telah diselesaikan
                    </div>
                </div>
                <div class="text-end">
                    <div style="font-size:1.5rem;font-weight:700;color:var(--edu-primary);">
                        {{ $totalAvailable > 0 ? round(($completedCount / $totalAvailable) * 100) : 0 }}%
                    </div>
                </div>
            </div>
            <div class="progress" style="height:8px;">
                <div class="progress-bar bg-primary"
                     style="width: {{ $totalAvailable > 0 ? ($completedCount / $totalAvailable) * 100 : 0 }}%"></div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="edu-card mb-3">
        <div class="edu-card-body">
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm"
                       placeholder="Cari materi..." style="max-width: 260px;">
                <select name="subject" class="form-select form-select-sm" style="max-width: 220px;">
                    <option value="">Semua Mata Pelajaran</option>
                    @foreach ($subjects as $s)
                        <option value="{{ $s->id }}" @selected($subjectId == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-edu-primary">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
                @if ($search || $subjectId)
                    <a href="{{ route('siswa.materials.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-lg me-1"></i> Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- Grid kartu materi --}}
    <div class="row g-3">
        @forelse ($materials as $m)
            @php
                $isCompleted = $m->progress->isNotEmpty() && $m->progress->first()->is_completed;
                $fileIcon = match ($m->file_type) {
                    'pdf' => 'file-earmark-pdf',
                    'docx' => 'file-earmark-word',
                    'pptx' => 'file-earmark-ppt',
                    'image' => 'file-earmark-image',
                    default => 'file-earmark-text',
                };
            @endphp
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('siswa.materials.show', $m) }}" class="text-decoration-none">
                    <div class="edu-card h-100" style="transition:transform .15s, box-shadow .15s;">
                        <div class="edu-card-body d-flex flex-column h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="edu-stat-icon primary" style="width:42px;height:42px;font-size:1.1rem;">
                                    <i class="bi bi-{{ $fileIcon }}"></i>
                                </div>
                                @if ($isCompleted)
                                    <span class="badge bg-success-subtle text-success-emphasis">
                                        <i class="bi bi-check-circle-fill me-1"></i> Selesai
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Belum</span>
                                @endif
                            </div>
                            <div class="text-primary small mb-1">{{ $m->subject->name ?? '—' }}</div>
                            <div class="fw-semibold mb-2" style="color:var(--edu-secondary);">
                                {{ $m->title }}
                            </div>
                            <div class="text-muted small mb-3 flex-grow-1" style="min-height:2.4em;">
                                {{ Str::limit($m->description, 90) ?: 'Klik untuk membuka materi.' }}
                            </div>
                            <div class="d-flex justify-content-between align-items-center small text-muted pt-2 border-top">
                                <span><i class="bi bi-calendar3"></i> {{ $m->published_at?->format('d M Y') }}</span>
                                @if ($m->hasFile())
                                    <span><i class="bi bi-paperclip"></i> {{ $m->file_type }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="edu-card">
                    <div class="edu-empty">
                        <i class="bi bi-inbox"></i>
                        <p>Belum ada materi yang dipublikasikan untuk kelas Anda.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($materials->hasPages())
        <div class="mt-3 d-flex justify-content-center">{{ $materials->links() }}</div>
    @endif
@endsection