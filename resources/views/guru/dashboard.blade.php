@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Dashboard Guru</h1>
        <p class="edu-page-subtitle">
            Selamat datang, {{ auth()->user()->name }}. Berikut ringkasan aktivitas mengajar Anda.
        </p>
    </div>

    {{-- ================= STAT CARDS ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon primary"><i class="bi bi-book-fill"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['mapel']) }}</div>
                    <div class="edu-stat-label">Mata Pelajaran</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon info"><i class="bi bi-journal-text"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['materi']) }}</div>
                    <div class="edu-stat-label">Materi Dibuat</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon pink"><i class="bi bi-ui-checks"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['quiz']) }}</div>
                    <div class="edu-stat-label">Quiz Dibuat</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon warning"><i class="bi bi-people-fill"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['siswa']) }}</div>
                    <div class="edu-stat-label">Siswa Aktif</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= RATA-RATA NILAI ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="edu-card">
                <div class="edu-card-body d-flex align-items-center gap-3">
                    <div class="edu-stat-icon success" style="width:60px;height:60px;font-size:1.6rem;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Rata-rata Nilai Quiz Siswa Anda</div>
                        <div style="font-size:1.8rem;font-weight:700;color:var(--edu-secondary);">
                            {{ $avgScore !== null ? number_format($avgScore, 1) : '—' }}
                            @if ($avgScore !== null)
                                <span class="text-muted" style="font-size:1rem;font-weight:400;">/ 100</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- ================= QUIZ AKTIF ================= --}}
        <div class="col-lg-6">
            <div class="edu-card h-100">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-broadcast me-1 text-primary"></i> Quiz Sedang Aktif
                    </h2>
                </div>
                <div class="edu-card-body p-0">
                    @forelse ($activeQuizzes as $quiz)
                        <div class="px-3 py-2 border-bottom">
                            <div class="fw-semibold small">{{ $quiz->title }}</div>
                            <div class="text-muted" style="font-size:.75rem;">
                                <i class="bi bi-book"></i> {{ $quiz->subject->name }}
                                <span class="mx-1">·</span>
                                <i class="bi bi-clock"></i> {{ $quiz->duration_minutes }} menit
                                <span class="mx-1">·</span>
                                <i class="bi bi-calendar-x"></i>
                                Berakhir {{ $quiz->end_at->diffForHumans() }}
                            </div>
                        </div>
                    @empty
                        <div class="edu-empty">
                            <i class="bi bi-ui-checks"></i>
                            <p>Tidak ada quiz yang sedang aktif.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ================= AKTIVITAS SISWA TERBARU ================= --}}
        <div class="col-lg-6">
            <div class="edu-card h-100">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-activity me-1 text-primary"></i> Aktivitas Siswa Terbaru
                    </h2>
                </div>
                <div class="edu-card-body p-0">
                    @forelse ($recentAttempts as $attempt)
                        <div class="px-3 py-2 border-bottom">
                            <div class="d-flex justify-content-between">
                                <div class="small fw-semibold">{{ $attempt->student->name ?? '-' }}</div>
                                <div class="text-muted" style="font-size:.72rem;">
                                    {{ $attempt->started_at?->diffForHumans() }}
                                </div>
                            </div>
                            <div class="text-muted" style="font-size:.78rem;">
                                {{ $attempt->quiz->title ?? '-' }}
                                @if ($attempt->score !== null)
                                    <span class="badge bg-success-subtle text-success-emphasis ms-1">
                                        {{ number_format($attempt->score, 0) }}
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis ms-1">
                                        Belum selesai
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="edu-empty">
                            <i class="bi bi-hourglass"></i>
                            <p>Belum ada aktivitas siswa.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection