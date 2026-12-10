@extends('layouts.app')

@section('title', 'Laporan Global')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Laporan Global</h1>
        <p class="edu-page-subtitle">Statistik keseluruhan penggunaan aplikasi EduSmart AI.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="edu-stat">
                <div class="edu-stat-icon primary"><i class="bi bi-people-fill"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['total_users']) }}</div>
                    <div class="edu-stat-label">Total Pengguna</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="edu-stat">
                <div class="edu-stat-icon info"><i class="bi bi-journal-check"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['total_attempts']) }}</div>
                    <div class="edu-stat-label">Total Quiz Dikerjakan</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="edu-stat">
                <div class="edu-stat-icon warning"><i class="bi bi-graph-up"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ $stats['avg_score'] }}</div>
                    <div class="edu-stat-label">Rata-rata Nilai Global</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="edu-stat">
                <div class="edu-stat-icon success"><i class="bi bi-award"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ $stats['pass_rate'] }}%</div>
                    <div class="edu-stat-label">Tingkat Kelulusan</div>
                </div>
            </div>
        </div>
    </div>

    <div class="edu-card">
        <div class="edu-card-header">
            <h2 class="edu-card-title"><i class="bi bi-diagram-3 me-1 text-primary"></i> Distribusi Siswa per Kelas</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th class="text-center">Jumlah Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($classStats as $c)
                        <tr>
                            <td class="fw-semibold">{{ $c->name }}</td>
                            <td class="small text-muted">{{ $c->major->name ?? '-' }}</td>
                            <td class="text-center"><span class="badge bg-primary">{{ $c->students_count }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection