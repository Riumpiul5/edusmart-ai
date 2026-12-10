@extends('layouts.app')

@section('title', 'Riwayat Quiz')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Riwayat Quiz</h1>
        <p class="edu-page-subtitle">Semua attempt quiz yang pernah Anda kerjakan.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon primary"><i class="bi bi-list-check"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ $stats['total'] }}</div>
                    <div class="edu-stat-label">Total Dikerjakan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon info"><i class="bi bi-graph-up"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ $stats['avg'] !== null ? number_format($stats['avg'], 1) : '—' }}</div>
                    <div class="edu-stat-label">Rata-rata</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon success"><i class="bi bi-trophy"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ $stats['best'] !== null ? number_format($stats['best'], 0) : '—' }}</div>
                    <div class="edu-stat-label">Nilai Tertinggi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon warning"><i class="bi bi-award"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ $stats['passed'] }}</div>
                    <div class="edu-stat-label">Lulus</div>
                </div>
            </div>
        </div>
    </div>

    <div class="edu-card">
        <div class="edu-card-body p-0">
            @forelse ($attempts as $att)
                <div class="px-3 py-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div class="flex-grow-1">
                            <div class="fw-semibold small">{{ $att->quiz->title }}</div>
                            <div class="text-muted" style="font-size:.75rem;">
                                {{ $att->started_at->format('d M Y H:i') }}
                                @if ($att->duration_seconds)
                                    · {{ $att->duration_for_humans }}
                                @endif
                            </div>
                            <div class="mt-1">
                                <span class="badge bg-{{ $att->is_passed ? 'success' : 'danger' }}-subtle text-{{ $att->is_passed ? 'success' : 'danger' }}-emphasis small">
                                    {{ $att->is_passed ? 'Lulus' : 'Belum Lulus' }}
                                </span>
                                @if ($att->status === 'expired')
                                    <span class="badge bg-warning-subtle text-warning-emphasis small">
                                        <i class="bi bi-clock"></i> Waktu habis
                                    </span>
                                @endif
                                <span class="badge bg-secondary-subtle text-secondary-emphasis small">
                                    Benar {{ $att->correct_count }}/{{ $att->total_questions }}
                                </span>
                            </div>
                        </div>
                        <div class="text-end">
                            <div style="font-size:1.5rem;font-weight:700;color:{{ $att->is_passed ? 'var(--edu-primary)' : '#dc2626' }};">
                                {{ $att->score !== null ? number_format($att->score, 1) : '—' }}
                            </div>
                            <a href="{{ route('siswa.attempts.result', $att) }}"
                               class="btn btn-sm btn-outline-primary mt-1">
                                <i class="bi bi-eye"></i> Lihat
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="edu-empty">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada riwayat quiz. Mulai kerjakan quiz pertama Anda!</p>
                </div>
            @endforelse
        </div>
    </div>

    @if ($attempts->hasPages())
        <div class="mt-3 d-flex justify-content-center">{{ $attempts->links() }}</div>
    @endif
@endsection