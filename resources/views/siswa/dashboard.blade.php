@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Dashboard Siswa</h1>
        <p class="edu-page-subtitle">
            Halo, {{ auth()->user()->name }}! Semangat belajar hari ini.
        </p>
    </div>
    {{-- ================= STAT CARDS ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon info"><i class="bi bi-journal-text"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['materi']) }}</div>
                    <div class="edu-stat-label">Materi Tersedia</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon pink"><i class="bi bi-ui-checks"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['quiz']) }}</div>
                    <div class="edu-stat-label">Quiz Tersedia</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon warning"><i class="bi bi-check2-square"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['dikerjakan']) }}</div>
                    <div class="edu-stat-label">Quiz Dikerjakan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="edu-stat">
                <div class="edu-stat-icon success"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">
                        {{ $stats['rata_nilai'] !== null ? number_format($stats['rata_nilai'], 1) : '—' }}
                    </div>
                    <div class="edu-stat-label">Rata-rata Nilai</div>
                </div>
            </div>
        </div>
        
    </div>

    {{-- ================= QUIZ TERSEDIA ================= --}}
    <div class="edu-card">

    <div class="edu-card-header">
        <h2 class="edu-card-title">...</h2>
            <a href="{{ route('siswa.quizzes.index') }}" class="btn btn-sm btn-outline-primary">
                Semua Quiz <i class="bi bi-arrow-right"></i>
            </a>
    </div>

        <div class="edu-card-header">
            <h2 class="edu-card-title">
                <i class="bi bi-clipboard-check-fill me-1 text-primary"></i> Quiz yang Tersedia
            </h2>
        </div>
        <div class="edu-card-body p-0">
            @forelse ($availableQuizzes as $quiz)
                <div class="px-3 py-3 border-bottom d-flex align-items-center gap-3">
                    <div class="edu-stat-icon primary" style="width:44px;height:44px;font-size:1.15rem;">
                        <i class="bi bi-ui-checks"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold">{{ $quiz->title }}</div>
                        <div class="text-muted" style="font-size:.78rem;">
                            <i class="bi bi-book"></i> {{ $quiz->subject->name }}
                            <span class="mx-1">·</span>
                            <i class="bi bi-clock"></i> {{ $quiz->duration_minutes }} menit
                            <span class="mx-1">·</span>
                            <i class="bi bi-calendar-x"></i> Berakhir {{ $quiz->end_at->diffForHumans() }}
                        </div>
                    </div>
                    {{-- Tombol mengerjakan akan aktif di Tahap 9 --}}
                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Segera</span> 
                    <a href="{{ route('siswa.quizzes.show', $quiz) }}" class="btn btn-sm btn-edu-primary">
                        <i class="bi bi-play-fill"></i> Kerjakan
                    </a>
                </div>
            @empty
                <div class="edu-empty">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada quiz yang dapat dikerjakan saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection