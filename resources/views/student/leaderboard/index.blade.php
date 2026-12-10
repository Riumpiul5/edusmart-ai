@extends('layouts.app')

@section('title', 'Leaderboard')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Peringkat (Leaderboard)</h1>
        <p class="edu-page-subtitle">Lihat posisi Anda berdasarkan nilai quiz.</p>
    </div>

    <div class="edu-card mb-3">
        <div class="edu-card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Mata Pelajaran</label>
                    <select name="subject" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">— Pilih Mata Pelajaran —</option>
                        @foreach ($subjects as $s)
                            <option value="{{ $s->id }}" @selected($subjectId == $s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Quiz Spesifik (Opsional)</label>
                    <select name="quiz" class="form-select form-select-sm">
                        <option value="">Semua Quiz di Mapel Ini</option>
                        @foreach ($quizzes as $q)
                            <option value="{{ $q->id }}" @selected($quizId == $q->id)>{{ $q->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-edu-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    @if ($quizId || $subjectId)
        @if ($top10->isNotEmpty())
            {{-- Kartu Peringkat Saya --}}
            @if ($myRanking)
                <div class="edu-card mb-3" style="background: linear-gradient(135deg, #2563EB 0%, #1d4ed8 100%); color: white;">
                    <div class="edu-card-body d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:60px;height:60px;font-size:1.5rem;">
                                #{{ $myRanking->rank }}
                            </div>
                            <div>
                                <div class="small opacity-75">Peringkat Anda</div>
                                <div class="fs-5 fw-bold">{{ $myRanking->student->name }}</div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="small opacity-75">Nilai</div>
                            <div class="fs-3 fw-bold">{{ number_format($myRanking->score, 1) }}</div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info small">
                    <i class="bi bi-info-circle me-1"></i> Anda belum mengerjakan quiz di kategori ini.
                </div>
            @endif

            {{-- Top 10 --}}
            <div class="edu-card">
                <div class="edu-card-header">
                    <h2 class="edu-card-title"><i class="bi bi-trophy-fill text-warning me-1"></i> {{ $title }}</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width:80px;">Rank</th>
                                <th>Nama Siswa</th>
                                <th class="text-center">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($top10 as $row)
                                <tr class="{{ $row->student_id === auth()->id() ? 'table-primary' : '' }}">
                                    <td class="text-center fw-bold">
                                        @if($row->rank === 1) <i class="bi bi-trophy-fill text-warning"></i> 1
                                        @elseif($row->rank === 2) <i class="bi bi-trophy-fill text-secondary"></i> 2
                                        @elseif($row->rank === 3) <i class="bi bi-trophy-fill" style="color:#b45309;"></i> 3
                                        @else {{ $row->rank }} @endif
                                    </td>
                                    <td>
                                        {{ $row->display_name }}
                                    </td>
                                    <td class="text-center fw-bold">{{ number_format($row->score, 1) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="edu-card">
                <div class="edu-empty">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada data nilai untuk filter yang dipilih.</p>
                </div>
            </div>
        @endif
    @else
        <div class="edu-card">
            <div class="edu-empty">
                <i class="bi bi-funnel"></i>
                <p>Pilih Mata Pelajaran atau Quiz terlebih dahulu untuk menampilkan peringkat.</p>
            </div>
        </div>
    @endif
@endsection