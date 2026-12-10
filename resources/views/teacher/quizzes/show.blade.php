@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">{{ $quiz->title }}</h1>
            <p class="edu-page-subtitle">
                <a href="{{ route('guru.quizzes.index') }}" class="text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar quiz
                </a>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('guru.quizzes.edit', $quiz) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1"></i> Edit Quiz
            </a>
            @if ($quiz->status === 'draft')
                <form method="POST" action="{{ route('guru.quizzes.publish', $quiz) }}"
                      onsubmit="return confirm('Publikasikan quiz ini? Siswa akan dapat mengerjakannya.');">
                    @csrf @method('PATCH')
                    <button class="btn btn-success">
                        <i class="bi bi-send me-1"></i> Publikasikan
                    </button>
                </form>
            @elseif ($quiz->status === 'published')
                <form method="POST" action="{{ route('guru.quizzes.close', $quiz) }}"
                      onsubmit="return confirm('Tutup quiz ini? Siswa tidak dapat mengerjakan lagi.');">
                    @csrf @method('PATCH')
                    <button class="btn btn-outline-warning">
                        <i class="bi bi-lock me-1"></i> Tutup Quiz
                    </button>
                </form>
            @elseif ($quiz->status === 'closed')
                <form method="POST" action="{{ route('guru.quizzes.reopen', $quiz) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-outline-success">
                        <i class="bi bi-unlock me-1"></i> Buka Kembali
                    </button>
                </form>
            @endif
            @if (!$quiz->hasAttempts())
                <form method="POST" action="{{ route('guru.quizzes.destroy', $quiz) }}"
                      onsubmit="return confirm('Hapus quiz beserta semua soalnya?');">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Info ringkas --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="edu-stat">
                <div class="edu-stat-icon primary"><i class="bi bi-book"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value" style="font-size:1rem;">{{ $quiz->subject->name ?? '—' }}</div>
                    <div class="edu-stat-label">Mata Pelajaran</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="edu-stat">
                <div class="edu-stat-icon info"><i class="bi bi-ui-checks"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ $quiz->questions->count() }}</div>
                    <div class="edu-stat-label">Soal</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="edu-stat">
                <div class="edu-stat-icon warning"><i class="bi bi-clock"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ $quiz->duration_minutes }} mnt</div>
                    <div class="edu-stat-label">Durasi</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="edu-stat">
                <div class="edu-stat-icon success"><i class="bi bi-award"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ $quiz->kkm }}</div>
                    <div class="edu-stat-label">KKM</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Info tambahan --}}
    <div class="edu-card mb-3">
        <div class="edu-card-body small">
            <div class="row g-2">
                <div class="col-md-4"><strong>Status:</strong>
                    <span class="badge bg-{{ $quiz->status === 'published' ? 'success' : ($quiz->status === 'closed' ? 'secondary' : 'warning') }}-subtle text-{{ $quiz->status === 'published' ? 'success' : ($quiz->status === 'closed' ? 'secondary' : 'warning') }}-emphasis text-capitalize ms-1">
                        {{ $quiz->status }}
                    </span>
                </div>
                <div class="col-md-4"><strong>Periode:</strong>
                    {{ $quiz->start_at->format('d M Y H:i') }} — {{ $quiz->end_at->format('d M Y H:i') }}
                </div>
                <div class="col-md-4"><strong>Max Percobaan:</strong> {{ $quiz->max_attempts }}×</div>
                <div class="col-md-4"><strong>Acak Soal:</strong> {{ $quiz->shuffle_questions ? 'Ya' : 'Tidak' }}</div>
                <div class="col-md-4"><strong>Acak Opsi:</strong> {{ $quiz->shuffle_options ? 'Ya' : 'Tidak' }}</div>
                <div class="col-md-4"><strong>Nilai Langsung:</strong> {{ $quiz->show_result_immediately ? 'Ya' : 'Tidak' }}</div>
                @if ($quiz->show_answers_after)
                    <div class="col-md-4"><strong>Pembahasan:</strong> {{ $quiz->show_answers_after->format('d M Y H:i') }}</div>
                @endif
                @if ($quiz->material)
                    <div class="col-md-8"><strong>Materi Terkait:</strong> {{ $quiz->material->title }}</div>
                @endif
            </div>
            @if ($quiz->description)
                <hr class="my-2">
                <div class="text-muted">{{ $quiz->description }}</div>
            @endif
            @if ($quiz->instructions)
                <hr class="my-2">
                <div><strong>Instruksi:</strong></div>
                <div class="text-muted">{!! nl2br(e($quiz->instructions)) !!}</div>
            @endif
        </div>
    </div>

    {{-- Soal list --}}
    <div class="edu-card">
        <div class="edu-card-header">
            <h2 class="edu-card-title">
                <i class="bi bi-list-ol me-1 text-primary"></i> Daftar Soal
            </h2>
            @if ($quiz->canModifyQuestions())
                <a href="{{ route('guru.quizzes.questions.create', $quiz) }}" class="btn btn-sm btn-edu-primary">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Soal
                </a>
            @else
                <span class="badge bg-secondary-subtle text-secondary-emphasis">
                    <i class="bi bi-lock me-1"></i> Soal terkunci (sudah ada attempt)
                </span>
            @endif
        </div>
        <div class="edu-card-body p-0">
            @forelse ($quiz->questions as $i => $q)
                <div class="border-bottom p-3">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div class="flex-grow-1">
                            <div class="d-flex gap-2 mb-1">
                                <span class="badge bg-primary-subtle text-primary-emphasis">
                                    Soal {{ $i + 1 }}
                                </span>
                                @php
                                    $typeLabel = match ($q->type) {
                                        'multiple_choice' => 'PG',
                                        'true_false' => 'B/S',
                                        'short_answer' => 'Isian',
                                        default => '?',
                                    };
                                @endphp
                                <span class="badge bg-info-subtle text-info-emphasis">{{ $typeLabel }}</span>
                                <span class="badge bg-secondary-subtle text-secondary-emphasis">Bobot: {{ $q->weight }}</span>
                                @if ($q->source_bank_id)
                                    <span class="badge bg-success-subtle text-success-emphasis">
                                        <i class="bi bi-collection"></i> Dari bank soal
                                    </span>
                                @endif
                            </div>
                            <div class="mb-2">{!! nl2br(e($q->question_text)) !!}</div>

                            {{-- Preview opsi --}}
                            @if ($q->options->isNotEmpty())
                                <ul class="list-unstyled ms-3 mb-0 small">
                                    @foreach ($q->options as $opt)
                                        <li class="{{ $opt->is_correct ? 'fw-semibold text-success' : 'text-muted' }}">
                                            <i class="bi bi-{{ $opt->is_correct ? 'check-circle-fill' : 'circle' }} me-1"></i>
                                            {{ $opt->option_text }}
                                            @if ($opt->is_correct)
                                                <span class="badge bg-success text-white ms-1" style="font-size:.6rem;">KUNCI</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @elseif ($q->isShortAnswer())
                                <div class="small">
                                    <strong>Jawaban benar:</strong>
                                    <code>{{ $q->correct_answer_text }}</code>
                                </div>
                            @endif
                        </div>

                        @if ($quiz->canModifyQuestions())
                            <div class="d-flex gap-1">
                                <a href="{{ route('guru.quizzes.questions.edit', [$quiz, $q]) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST"
                                      action="{{ route('guru.quizzes.questions.destroy', [$quiz, $q]) }}"
                                      onsubmit="return confirm('Hapus soal ini?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="edu-empty">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada soal. Klik "Tambah Soal" untuk memulai.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection