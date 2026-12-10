@extends('layouts.app')

@section('title', 'Hasil Quiz')

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Hasil Quiz Siswa</h1>
            <p class="edu-page-subtitle">Daftar semua attempt quiz yang telah dikerjakan siswa.</p>
        </div>
    </div>

    <div class="edu-card mb-3">
        <div class="edu-card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Filter Quiz</label>
                    <select name="quiz" class="form-select form-select-sm">
                        <option value="">Semua Quiz</option>
                        @foreach ($quizzes as $q)
                            <option value="{{ $q->id }}" @selected($quizId == $q->id)>{{ $q->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Cari Siswa</label>
                    <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Nama atau NIS...">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-sm btn-edu-primary flex-grow-1">Filter</button>
                    <a href="{{ route('guru.results.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="edu-card">
        <div class="edu-card-header">
            <h2 class="edu-card-title">
                <i class="bi bi-check2-square me-1 text-primary"></i> Total: {{ $attempts->total() }} Attempt
            </h2>
            <div class="d-flex gap-2">
                <a href="{{ route('guru.results.export-excel', request()->query()) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> Excel
                </a>
                <a href="{{ route('guru.results.export-pdf', request()->query()) }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Siswa</th>
                        <th>Quiz</th>
                        <th class="text-center">Benar/Salah</th>
                        <th class="text-center">Nilai</th>
                        <th>Status</th>
                        <th>Waktu Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attempts as $a)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $a->student->name }}</div>
                                <div class="text-muted small">{{ $a->student->nis }}</div>
                            </td>
                            <td class="small">{{ $a->quiz->title }}</td>
                            <td class="text-center">
                                <span class="text-success fw-semibold">{{ $a->correct_count }}</span> / 
                                <span class="text-danger fw-semibold">{{ $a->wrong_count }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $a->is_passed ? 'success' : 'danger' }}-subtle text-{{ $a->is_passed ? 'success' : 'danger' }}-emphasis fs-6">
                                    {{ number_format($a->score, 1) }}
                                </span>
                            </td>
                            <td>
                                @if($a->status === 'expired')
                                    <span class="badge bg-warning-subtle text-warning-emphasis small"><i class="bi bi-clock"></i> Waktu Habis</span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary-emphasis small">Selesai</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $a->submitted_at?->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i> Belum ada hasil quiz.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($attempts->hasPages())
            <div class="px-3 py-2 border-top">{{ $attempts->links() }}</div>
        @endif
    </div>
@endsection