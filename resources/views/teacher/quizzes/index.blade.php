@extends('layouts.app')

@section('title', 'Kelola Quiz')

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Kelola Quiz</h1>
            <p class="edu-page-subtitle">Buat dan kelola quiz untuk siswa Anda.</p>
        </div>
        <a href="{{ route('guru.quizzes.create') }}" class="btn btn-edu-primary">
            <i class="bi bi-plus-lg me-1"></i> Buat Quiz
        </a>
    </div>

    <div class="edu-card">
        <div class="edu-card-header flex-wrap gap-2">
            <h2 class="edu-card-title">
                <i class="bi bi-ui-checks me-1 text-primary"></i> Total: {{ $quizzes->total() }}
            </h2>
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm"
                       placeholder="Cari judul quiz..." style="max-width: 220px;">
                <select name="subject" class="form-select form-select-sm" style="max-width: 170px;">
                    <option value="">Semua Mapel</option>
                    @foreach ($subjects as $s)
                        <option value="{{ $s->id }}" @selected($subjectId == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select form-select-sm" style="max-width: 150px;">
                    <option value="">Semua Status</option>
                    <option value="draft" @selected($status === 'draft')>Draft</option>
                    <option value="published" @selected($status === 'published')>Publik</option>
                    <option value="closed" @selected($status === 'closed')>Ditutup</option>
                </select>
                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Judul Quiz</th>
                        <th>Mapel</th>
                        <th>Soal</th>
                        <th>Durasi</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th class="text-end" style="width:120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($quizzes as $q)
                        @php
                            $statusBadge = match ($q->status) {
                                'published' => 'success',
                                'closed' => 'secondary',
                                default => 'warning',
                            };
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $q->title }}</td>
                            <td class="small">{{ $q->subject->name ?? '—' }}</td>
                            <td class="text-center"><span class="badge bg-info-subtle text-info-emphasis">{{ $q->questions_count }}</span></td>
                            <td class="small">{{ $q->duration_minutes }} mnt</td>
                            <td class="small text-muted">
                                {{ $q->start_at->format('d M') }} — {{ $q->end_at->format('d M Y') }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $statusBadge }}-subtle text-{{ $statusBadge }}-emphasis text-capitalize">
                                    {{ $q->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('guru.quizzes.show', $q) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada quiz.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($quizzes->hasPages())
            <div class="px-3 py-2 border-top">{{ $quizzes->links() }}</div>
        @endif
    </div>
@endsection