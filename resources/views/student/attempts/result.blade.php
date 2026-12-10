@extends('layouts.app')

@section('title', 'Hasil: ' . $quiz->title)

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Hasil Quiz</h1>
        <p class="edu-page-subtitle">
            <a href="{{ route('siswa.quizzes.show', $quiz) }}" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke quiz
            </a>
        </p>
    </div>

    @if (!$showResult)
        <div class="edu-card">
            <div class="edu-empty">
                <i class="bi bi-hourglass-split"></i>
                <p>Nilai Anda akan ditampilkan setelah diumumkan oleh guru.</p>
            </div>
        </div>
    @else
        {{-- Big score card --}}
        <div class="edu-card mb-3" style="background:linear-gradient(135deg, {{ $attempt->is_passed ? '#16a34a' : '#dc2626' }} 0%, {{ $attempt->is_passed ? '#059669' : '#b91c1c' }} 100%);color:#fff;">
            <div class="edu-card-body py-4 text-center">
                <div style="font-size:.9rem;opacity:.9;">{{ $quiz->title }}</div>
                <div style="font-size:4rem;font-weight:800;line-height:1.1;">{{ number_format($attempt->score, 1) }}</div>
                <div class="mb-3">
                    @if ($attempt->is_passed)
                        <span class="badge bg-white text-success fs-6 px-3">
                            <i class="bi bi-check-circle-fill me-1"></i> Lulus (KKM {{ $quiz->kkm }})
                        </span>
                    @else
                        <span class="badge bg-white text-danger fs-6 px-3">
                            <i class="bi bi-x-circle-fill me-1"></i> Belum Lulus (KKM {{ $quiz->kkm }})
                        </span>
                    @endif
                </div>
                @if ($attempt->status === 'expired')
                    <div class="small" style="opacity:.85;">
                        <i class="bi bi-clock"></i> Dikumpulkan otomatis (waktu habis)
                    </div>
                @endif
            </div>
        </div>

        {{-- Statistik --}}
        <div class="row g-3 mb-3">
            <div class="col-md-3 col-6">
                <div class="edu-stat">
                    <div class="edu-stat-icon success"><i class="bi bi-check-circle"></i></div>
                    <div class="edu-stat-body">
                        <div class="edu-stat-value">{{ $attempt->correct_count }}</div>
                        <div class="edu-stat-label">Benar</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="edu-stat">
                    <div class="edu-stat-icon danger"><i class="bi bi-x-circle"></i></div>
                    <div class="edu-stat-body">
                        <div class="edu-stat-value">{{ $attempt->wrong_count }}</div>
                        <div class="edu-stat-label">Salah</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="edu-stat">
                    <div class="edu-stat-icon primary"><i class="bi bi-list-check"></i></div>
                    <div class="edu-stat-body">
                        <div class="edu-stat-value">{{ $attempt->total_questions }}</div>
                        <div class="edu-stat-label">Total Soal</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="edu-stat">
                    <div class="edu-stat-icon info"><i class="bi bi-clock"></i></div>
                    <div class="edu-stat-body">
                        <div class="edu-stat-value" style="font-size:1.1rem;">{{ $attempt->duration_for_humans }}</div>
                        <div class="edu-stat-label">Waktu</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Review jawaban (jika diizinkan) --}}
        @if ($showAnswers)
            <div class="edu-card">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-list-check me-1 text-primary"></i> Pembahasan Jawaban
                    </h2>
                </div>
                <div class="edu-card-body p-0">
                    @foreach ($attempt->answers as $i => $ans)
                        @php
                            $q = $ans->question;
                            $correctOpt = $q->options->firstWhere('is_correct', true);
                        @endphp
                        <div class="p-3 border-bottom">
                            <div class="d-flex gap-2 mb-2">
                                <span class="badge bg-primary text-white">Soal {{ $i + 1 }}</span>
                                @if ($ans->is_correct)
                                    <span class="badge bg-success-subtle text-success-emphasis">
                                        <i class="bi bi-check-circle-fill"></i> Benar
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger-emphasis">
                                        <i class="bi bi-x-circle-fill"></i> Salah
                                    </span>
                                @endif
                                <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                    Skor: {{ number_format($ans->score_earned, 1) }}/{{ $q->weight }}
                                </span>
                            </div>
                            <div class="mb-2">{!! nl2br(e($q->question_text)) !!}</div>

                            @if ($q->isShortAnswer())
                                <div class="small">
                                    <div>
                                        <strong>Jawaban Anda:</strong>
                                        <code class="{{ $ans->is_correct ? 'text-success' : 'text-danger' }}">
                                            {{ $ans->answer_text ?: '(kosong)' }}
                                        </code>
                                    </div>
                                    <div>
                                        <strong>Jawaban Benar:</strong>
                                        <code class="text-success">{{ $q->correct_answer_text }}</code>
                                    </div>
                                </div>
                            @else
                                <ul class="list-unstyled small mb-0">
                                    @foreach ($q->options as $opt)
                                        @php
                                            $isSelected = $ans->selected_option_id === $opt->id;
                                            $isCorrect = $opt->is_correct;
                                        @endphp
                                        <li class="mb-1 {{ $isCorrect ? 'text-success fw-semibold' : ($isSelected ? 'text-danger' : 'text-muted') }}">
                                            <i class="bi bi-{{ $isCorrect ? 'check-circle-fill' : ($isSelected ? 'x-circle-fill' : 'circle') }} me-1"></i>
                                            {{ $opt->option_text }}
                                            @if ($isSelected)
                                                <span class="badge bg-secondary text-white ms-1" style="font-size:.6rem;">PILIHAN ANDA</span>
                                            @endif
                                            @if ($isCorrect)
                                                <span class="badge bg-success text-white ms-1" style="font-size:.6rem;">KUNCI</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="alert alert-info small">
                <i class="bi bi-info-circle me-1"></i>
                Pembahasan jawaban akan ditampilkan
                @if ($quiz->show_answers_after)
                    mulai {{ $quiz->show_answers_after->format('d M Y H:i') }}
                @else
                    sesuai pengaturan guru
                @endif
                .
            </div>
        @endif
    @endif
@endsection