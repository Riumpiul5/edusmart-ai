@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Dashboard Admin</h1>
            <p class="edu-page-subtitle">
                Selamat datang, {{ auth()->user()->name }}. Berikut ringkasan sistem EduSmart AI.
            </p>
        </div>
        <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('d F Y') }}
        </span>
    </div>

    {{-- ================= STAT CARDS ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="edu-stat">
                <div class="edu-stat-icon primary"><i class="bi bi-people-fill"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['siswa']) }}</div>
                    <div class="edu-stat-label">Siswa</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="edu-stat">
                <div class="edu-stat-icon success"><i class="bi bi-person-video3"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['guru']) }}</div>
                    <div class="edu-stat-label">Guru</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="edu-stat">
                <div class="edu-stat-icon warning"><i class="bi bi-diagram-3-fill"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['kelas']) }}</div>
                    <div class="edu-stat-label">Kelas</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="edu-stat">
                <div class="edu-stat-icon purple"><i class="bi bi-book-fill"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['mapel']) }}</div>
                    <div class="edu-stat-label">Mata Pelajaran</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="edu-stat">
                <div class="edu-stat-icon info"><i class="bi bi-journal-text"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['materi']) }}</div>
                    <div class="edu-stat-label">Materi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="edu-stat">
                <div class="edu-stat-icon pink"><i class="bi bi-ui-checks"></i></div>
                <div class="edu-stat-body">
                    <div class="edu-stat-value">{{ number_format($stats['quiz']) }}</div>
                    <div class="edu-stat-label">Quiz</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= CHART ================= --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="edu-card">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-graph-up me-1 text-primary"></i> Aktivitas Sistem (7 Hari Terakhir)
                    </h2>
                </div>
                <div class="edu-card-body">
                    {{-- WAJIB: Beri container dengan tinggi pasti agar Chart.js tidak melebar --}}
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- ================= USER TERBARU ================= --}}
        <div class="col-lg-5">
            <div class="edu-card h-100">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-person-plus-fill me-1 text-primary"></i> Pengguna Terbaru
                    </h2>
                </div>
                <div class="edu-card-body p-0">
                    @forelse ($recentUsers as $u)
                        <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                            <img src="{{ $u->avatar_url }}" alt="" class="edu-user-avatar" width="36" height="36">
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold small text-truncate">{{ $u->name }}</div>
                                <div class="text-muted text-truncate" style="font-size:.75rem;">{{ $u->email }}</div>
                            </div>
                            <span class="badge bg-{{ $u->role === 'admin' ? 'danger' : ($u->role === 'guru' ? 'success' : 'primary') }}-subtle text-{{ $u->role === 'admin' ? 'danger' : ($u->role === 'guru' ? 'success' : 'primary') }}-emphasis text-capitalize">
                                {{ $u->role }}
                            </span>
                        </div>
                    @empty
                        <div class="edu-empty">
                            <i class="bi bi-people"></i>
                            <p>Belum ada pengguna terdaftar.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ================= AKTIVITAS TERBARU ================= --}}
        <div class="col-lg-7">
            <div class="edu-card h-100">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-clock-history me-1 text-primary"></i> Aktivitas Terbaru
                    </h2>
                </div>
                <div class="edu-card-body p-0">
                    @forelse ($recentActivity as $log)
                        <div class="px-3 py-2 border-bottom">
                            <div class="d-flex justify-content-between gap-2">
                                <div class="small fw-semibold">{{ $log->user->name ?? 'Sistem' }}</div>
                                <div class="text-muted" style="font-size:.72rem;">
                                    {{ $log->created_at?->diffForHumans() }}
                                </div>
                            </div>
                            <div class="text-muted" style="font-size:.8rem;">
                                {{ $log->description ?? $log->action }}
                            </div>
                        </div>
                    @empty
                        <div class="edu-empty">
                            <i class="bi bi-activity"></i>
                            <p>Belum ada aktivitas tercatat.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('activityChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Jumlah Aktivitas',
                    data: {!! json_encode($chartData) !!},
                    borderColor: '#2563EB',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#2563EB',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // Penting agar tidak melebar
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    });
</script>
@endpush