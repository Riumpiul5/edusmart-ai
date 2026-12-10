@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Log Aktivitas</h1>
        <p class="edu-page-subtitle">Rekam jejak semua tindakan yang dilakukan pengguna di sistem.</p>
    </div>

    <div class="edu-card">
        <div class="edu-card-header">
            <h2 class="edu-card-title"><i class="bi bi-clock-history me-1 text-primary"></i> Total: {{ $logs->total() }}</h2>
            <form method="GET" class="d-flex gap-2" style="max-width: 350px;">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari aksi / nama...">
                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="small text-muted">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>
                                @if ($log->user)
                                    <span class="fw-semibold">{{ $log->user->name }}</span>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis text-capitalize" style="font-size:.6rem;">{{ $log->user->role }}</span>
                                @else
                                    <span class="text-muted">Sistem</span>
                                @endif
                            </td>
                            <td><code class="small">{{ $log->action }}</code></td>
                            <td class="small">{{ $log->description ?? '-' }}</td>
                            <td class="small text-muted">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada log aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="px-3 py-2 border-top">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection