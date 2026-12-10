@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">{{ $quiz->title }}</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('siswa.quizzes.index') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar quiz
            </a>
        </p>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="edu-card mb-3">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-info-circle me-1 text-primary"></i> Informasi Quiz
                    </h2>
                    <span class="badge bg-primary-subtle text-primary-emphasis">{{ $quiz->subject->name }}</span>
                </div>
                <div class="edu-card-body">
                    @if ($quiz->material)
                        <div class="small text-muted mb-2">
                            <i class="bi bi-journal-text"></i> Materi terkait:
                            <strong>{{ $quiz->material->title }}</strong>
                        </div>
                    @endif
                    @if ($quiz->description)
                        <p class="mb-3">{{ $quiz->description }}</p>
                    @endif

                    <div class="row g-3 mb-3">
                        <div class="col-md-3 col-6">
                            <div class="text-muted small">Durasi</div>
                            <div class="fw-semibold">{{ $quiz->duration_minutes }} menit</div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-muted small">KKM</div>
                            <div class="fw-semibold">{{ $quiz->kkm }}</div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-muted small">Max Percobaan</div>
                            <div class="fw-semibold">{{ $quiz->max_attempts }}×</div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-muted small">Digunakan</div>
                            <div class="fw-semibold">{{ $usedAttempts }}×</div>
                        </div>
                    </div>

                    <div class="small text-muted mb-1">Periode:</div>
                    <div class="small mb-3">
                        {{ $quiz->start_at->format('d M Y H:i') }} — {{ $quiz->end_at->format('d M Y H:i') }}
                        <span class="badge bg-info-subtle text-info-emphasis ms-2">{{ $quiz->end_at->diffForHumans() }}</span>
                    </div>

                    @if ($quiz->instructions)
                        <div class="alert alert-info small mb-0">
                            <strong><i class="bi bi-info-circle-fill me-1"></i>Instruksi:</strong>
                            <div class="mt-1">{!! nl2br(e($quiz->instructions)) !!}</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Riwayat percobaan --}}
            @if ($myAttempts->isNotEmpty())
                <div class="edu-card">
                    <div class="edu-card-header">
                        <h2 class="edu-card-title">
                            <i class="bi bi-clock-history me-1 text-primary"></i> Riwayat Percobaan Anda
                        </h2>
                    </div>
                    <div class="edu-card-body p-0">
                        @foreach ($myAttempts as $att)
                            <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small fw-semibold">Percobaan ke-{{ $att->attempt_number }}</div>
                                    <div class="text-muted small">
                                        {{ $att->started_at->format('d M Y H:i') }}
                                        @if ($att->duration_seconds)
                                            · {{ $att->duration_for_humans }}
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($att->status === 'in_progress')
                                        <a href="{{ route('siswa.attempts.show', $att) }}"
                                           class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-play-fill"></i> Lanjutkan
                                        </a>
                                    @else
                                        @if ($att->score !== null)
                                            <span class="badge bg-{{ $att->is_passed ? 'success' : 'danger' }}-subtle text-{{ $att->is_passed ? 'success' : 'danger' }}-emphasis fs-6">
                                                {{ number_format($att->score, 0) }}
                                            </span>
                                        @endif
                                        <a href="{{ route('siswa.attempts.result', $att) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Lihat
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="edu-card">
                <div class="edu-card-body text-center">
                    @if ($inProgress)
                        <i class="bi bi-hourglass-split text-warning" style="font-size:3rem;"></i>
                        <h2 class="h6 mt-2 mb-2">Anda sedang mengerjakan quiz ini</h2>
                        <p class="text-muted small mb-3">
                            Sisa waktu: {{ max(0, now()->diffInMinutes($inProgress->expires_at, false)) }} menit
                        </p>
                        <a href="{{ route('siswa.attempts.show', $inProgress) }}" class="btn btn-warning w-100">
                            <i class="bi bi-play-fill me-1"></i> Lanjutkan Pengerjaan
                        </a>
                    @elseif ($canStart)
                        <i class="bi bi-play-circle text-primary" style="font-size:3rem;"></i>
                        <h2 class="h6 mt-2 mb-2">Siap mengerjakan?</h2>
                        <p class="text-muted small mb-3">
                            Timer akan berjalan segera setelah Anda menekan tombol di bawah. Pastikan koneksi stabil.
                        </p>
                        <form method="POST" action="{{ route('siswa.quizzes.start', $quiz) }}">
                            @csrf
                            <button class="btn btn-edu-primary w-100"
                                    onclick="return confirm('Mulai quiz sekarang? Timer akan langsung berjalan.');">
                                <i class="bi bi-play-fill me-1"></i> Mulai Quiz
                            </button>
                        </form>
                    @elseif ($usedAttempts >= $quiz->max_attempts)
                        <i class="bi bi-x-circle text-danger" style="font-size:3rem;"></i>
                        <h2 class="h6 mt-2 mb-2">Batas percobaan tercapai</h2>
                        <p class="text-muted small mb-0">
                            Anda telah menggunakan {{ $usedAttempts }}/{{ $quiz->max_attempts }} percobaan.
                        </p>
                    @else
                        <i class="bi bi-info-circle text-muted" style="font-size:3rem;"></i>
                        <h2 class="h6 mt-2 mb-2">Quiz belum dapat dikerjakan</h2>
                        <p class="text-muted small mb-0">
                            Quiz akan tersedia pada {{ $quiz->start_at->format('d M Y H:i') }}.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection