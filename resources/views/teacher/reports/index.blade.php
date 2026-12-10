@extends('layouts.app')

@section('title', 'Laporan Hasil Belajar')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Laporan Hasil Belajar</h1>
        <p class="edu-page-subtitle">Rekapitulasi nilai siswa berdasarkan mata pelajaran dan kelas.</p>
    </div>

    <div class="edu-card mb-3">
        <div class="edu-card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                    <select name="subject" class="form-select form-select-sm" required>
                        <option value="">— Pilih Mapel —</option>
                        @foreach ($subjects as $s)
                            <option value="{{ $s->id }}" @selected($subjectId == $s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kelas (Opsional)</label>
                    <select name="class" class="form-select form-select-sm">
                        <option value="">Semua Kelas</option>
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}" @selected($classId == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-sm btn-edu-primary w-100">Tampilkan Laporan</button>
                </div>
            </form>
        </div>
    </div>

    @if ($subjectId)
        <div class="row g-3 mb-3">
            <div class="col-md-3 col-6">
                <div class="edu-stat">
                    <div class="edu-stat-icon primary"><i class="bi bi-list-check"></i></div>
                    <div class="edu-stat-body">
                        <div class="edu-stat-value">{{ $stats['total'] }}</div>
                        <div class="edu-stat-label">Total Pengerjaan</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="edu-stat">
                    <div class="edu-stat-icon success"><i class="bi bi-graph-up"></i></div>
                    <div class="edu-stat-body">
                        <div class="edu-stat-value">{{ $stats['avg'] }}</div>
                        <div class="edu-stat-label">Rata-rata Nilai</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="edu-stat">
                    <div class="edu-stat-icon warning"><i class="bi bi-arrow-up"></i></div>
                    <div class="edu-stat-body">
                        <div class="edu-stat-value">{{ $stats['highest'] }}</div>
                        <div class="edu-stat-label">Nilai Tertinggi</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="edu-stat">
                    <div class="edu-stat-icon danger"><i class="bi bi-arrow-down"></i></div>
                    <div class="edu-stat-body">
                        <div class="edu-stat-value">{{ $stats['lowest'] }}</div>
                        <div class="edu-stat-label">Nilai Terendah</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="edu-card">
            <div class="edu-card-header">
                <h2 class="edu-card-title">Data Nilai Siswa</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Siswa</th>
                            <th>NIS</th>
                            <th>Quiz</th>
                            <th class="text-center">Benar/Salah</th>
                            <th class="text-center">Nilai</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attempts as $a)
                            <tr>
                                <td class="fw-semibold">{{ $a->student->name }}</td>
                                <td class="text-muted small">{{ $a->student->nis }}</td>
                                <td class="small">{{ $a->quiz->title }}</td>
                                <td class="text-center">
                                    <span class="text-success">{{ $a->correct_count }}</span> / 
                                    <span class="text-danger">{{ $a->wrong_count }}</span>
                                </td>
                                <td class="text-center fw-bold">{{ number_format($a->score, 1) }}</td>
                                <td class="small text-muted">{{ $a->submitted_at?->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="edu-card">
            <div class="edu-empty">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <p>Silakan pilih mata pelajaran untuk menampilkan laporan.</p>
            </div>
        </div>
    @endif
@endsection