@extends('layouts.app')

@section('title', 'Quiz Tersedia')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Quiz Tersedia</h1>
        <p class="edu-page-subtitle">Quiz dari mata pelajaran kelas Anda yang sedang aktif.</p>
    </div>

    <div class="row g-3">
        @forelse ($quizzes as $quiz)
            @php
                $myAttempts = $quiz->my_attempts_count;
                $remaining = $quiz->max_attempts - $myAttempts;
                $latestAttempt = $quiz->attempts->sortByDesc('id')->first();
                $hasInProgress = $quiz->attempts->where('status', 'in_progress')->isNotEmpty();
                $highestScore = $quiz->attempts->whereNotNull('score')->max('score');
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="edu-card h-100">
                    <div class="edu-card-body d-flex flex-column h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="edu-stat-icon primary" style="width:44px;height:44px;font-size:1.15rem;">
                                <i class="bi bi-ui-checks"></i>
                            </div>
                            @if ($hasInProgress)
                                <span class="badge bg-warning-subtle text-warning-emphasis">Sedang Berjalan</span>
                            @elseif ($highestScore !== null)
                                <span class="badge bg-{{ $highestScore >= $quiz->kkm ? 'success' : 'danger' }}-subtle text-{{ $highestScore >= $quiz->kkm ? 'success' : 'danger' }}-emphasis">
                                    Nilai: {{ number_format($highestScore, 0) }}
                                </span>
                            @endif
                        </div>

                        <div class="text-primary small mb-1">{{ $quiz->subject->name }}</div>
                        <div class="fw-semibold mb-2" style="color:var(--edu-secondary);">{{ $quiz->title }}</div>
                        <div class="text-muted small mb-3 flex-grow-1" style="min-height:2.2em;">
                            {{ Str::limit($quiz->description, 80) ?: 'Klik untuk melihat detail quiz.' }}
                        </div>

                        <div class="small text-muted mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span><i class="bi bi-clock"></i> {{ $quiz->duration_minutes }} menit</span>
                                <span><i class="bi bi-award"></i> KKM {{ $quiz->kkm }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span><i class="bi bi-calendar-x"></i> {{ $quiz->end_at->diffForHumans() }}</span>
                                <span class="text-{{ $remaining > 0 ? 'success' : 'danger' }}">
                                    {{ $remaining }}/{{ $quiz->max_attempts }} tersisa
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('siswa.quizzes.show', $quiz) }}"
                           class="btn btn-edu-primary btn-sm w-100">
                            {{ $hasInProgress ? 'Lanjutkan' : ($latestAttempt ? 'Lihat' : 'Mulai') }}
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="edu-card">
                    <div class="edu-empty">
                        <i class="bi bi-inbox"></i>
                        <p>Belum ada quiz yang tersedia untuk Anda saat ini.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($quizzes->hasPages())
        <div class="mt-3 d-flex justify-content-center">{{ $quizzes->links() }}</div>
    @endif
@endsection