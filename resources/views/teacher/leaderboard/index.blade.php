@extends('layouts.app')

@section('title', 'Leaderboard')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Leaderboard</h1>
        <p class="edu-page-subtitle">Peringkat siswa berdasarkan nilai quiz atau rata-rata mata pelajaran.</p>
    </div>

    <div class="edu-card mb-3">
        <div class="edu-card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Mata Pelajaran</label>
                    <select name="subject" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">— Pilih Mata Pelajaran —</option>
                        @foreach ($subjects as $s)
                            <option value="{{ $s->id }}" @selected($subjectId == $s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Quiz Spesifik (Opsional)</label>
                    <select name="quiz" class="form-select form-select-sm">
                        <option value="">Semua Quiz di Mapel Ini</option>
                        @foreach ($quizzes as $q)
                            <option value="{{ $q->id }}" @selected($quizId == $q->id)>{{ $q->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Cari Nama</label>
                    <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Nama siswa...">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-edu-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    @if ($quizId || $subjectId)
        @if ($data->isNotEmpty())
            <div class="row g-3 mb-3">
                <div class="col-md-3 col-6">
                    <div class="edu-stat">
                        <div class="edu-stat-icon primary"><i class="bi bi-people"></i></div>
                        <div class="edu-stat-body">
                            <div class="edu-stat-value">{{ $stats['total'] }}</div>
                            <div class="edu-stat-label">Total Peserta</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="edu-stat">
                        <div class="edu-stat-icon success"><i class="bi bi-graph-up"></i></div>
                        <div class="edu-stat-body">
                            <div class="edu-stat-value">{{ $stats['avg'] }}</div>
                            <div class="edu-stat-label">Rata-rata</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="edu-stat">
                        <div class="edu-stat-icon warning"><i class="bi bi-trophy"></i></div>
                        <div class="edu-stat-body">
                            <div class="edu-stat-value">{{ $stats['highest'] }}</div>
                            <div class="edu-stat-label">Tertinggi</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="edu-stat">
                        <div class="edu-stat-icon danger"><i class="bi bi-graph-down"></i></div>
                        <div class="edu-stat-body">
                            <div class="edu-stat-value">{{ $stats['lowest'] }}</div>
                            <div class="edu-stat-label">Terendah</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Podium Top 3 --}}
            <div class="edu-card mb-3">
                <div class="edu-card-header">
                    <h2 class="edu-card-title"><i class="bi bi-trophy-fill text-warning me-1"></i> {{ $title }}</h2>
                    <div class="d-flex gap-2">
                        <a href="{{ route('guru.leaderboard.export-excel', request()->query()) }}" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-file-earmark-excel me-1"></i> Excel
                        </a>
                        <a href="{{ route('guru.leaderboard.export-pdf', request()->query()) }}" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                        </a>
                    </div>
                </div>
                <div class="edu-card-body">
                    <div class="row g-3 justify-content-center align-items-end text-center">
                        {{-- Rank 2 --}}
                        @if(isset($data[1]))
                            <div class="col-md-3 order-1 order-md-1">
                                <div class="p-3 border rounded bg-light">
                                    <i class="bi bi-medal fs-1 text-secondary"></i>
                                    <div class="fw-bold mt-2">{{ $data[1]->student->name }}</div>
                                    <div class="fs-4 fw-bold">{{ number_format($data[1]->score, 1) }}</div>
                                    <div class="badge bg-secondary">Peringkat 2</div>
                                </div>
                            </div>
                        @endif

                        {{-- Rank 1 --}}
                        @if(isset($data[0]))
                            <div class="col-md-4 order-0 order-md-2">
                                <div class="p-4 border rounded" style="background:#fffbeb; border-color:#fcd34d !important;">
                                    <i class="bi bi-trophy-fill fs-1 text-warning"></i>
                                    <div class="fw-bold mt-2 fs-5">{{ $data[0]->student->name }}</div>
                                    <div class="fs-3 fw-bold text-warning">{{ number_format($data[0]->score, 1) }}</div>
                                    <div class="badge bg-warning text-dark">Peringkat 1</div>
                                </div>
                            </div>
                        @endif

                        {{-- Rank 3 --}}
                        @if(isset($data[2]))
                            <div class="col-md-3 order-2 order-md-3">
                                <div class="p-3 border rounded bg-light">
                                    <i class="bi bi-medal fs-1" style="color:#b45309;"></i>
                                    <div class="fw-bold mt-2">{{ $data[2]->student->name }}</div>
                                    <div class="fs-4 fw-bold">{{ number_format($data[2]->score, 1) }}</div>
                                    <div class="badge bg-secondary">Peringkat 3</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Tabel Lengkap --}}
            <div class="edu-card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width:100px;">Peringkat</th>
                                <th>Nama Siswa</th>
                                <th>NIS</th>
                                <th class="text-center">Nilai</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $row)
                                <tr class="{{ $row->rank <= 3 ? 'table-warning' : '' }}">
                                    <td class="text-center fw-bold fs-5">
                                        @if($row->rank === 1)
                                            <i class="bi bi-trophy-fill text-warning"></i> 1
                                        @elseif($row->rank === 2)
                                            <i class="bi bi-trophy-fill text-secondary"></i> 2
                                        @elseif($row->rank === 3)
                                            <i class="bi bi-trophy-fill" style="color:#b45309;"></i> 3
                                        @else
                                            {{ $row->rank }}
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $row->student->name }}</td>
                                    <td class="text-muted small">{{ $row->student->nis }}</td>
                                    <td class="text-center fs-5 fw-bold">{{ number_format($row->score, 1) }}</td>
                                    <td>
                                        @if($row->is_passed)
                                            <span class="badge bg-success-subtle text-success-emphasis">Lulus</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger-emphasis">Belum Lulus</span>
                                        @endif
                                    </td>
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
                <p>Pilih Mata Pelajaran atau Quiz terlebih dahulu untuk menampilkan leaderboard.</p>
            </div>
        </div>
    @endif
@endsection