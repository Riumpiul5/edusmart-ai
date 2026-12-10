@extends('layouts.app')

@section('title', 'Tahun Ajaran')

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Tahun Ajaran</h1>
            <p class="edu-page-subtitle">Kelola tahun ajaran dan semester aktif.</p>
        </div>
        <a href="{{ route('admin.years.create') }}" class="btn btn-edu-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tahun Ajaran
        </a>
    </div>

    <div class="edu-card">
        <div class="edu-card-header">
            <h2 class="edu-card-title"><i class="bi bi-calendar3 me-1 text-primary"></i> Total: {{ $years->total() }}</h2>
            <form method="GET" class="d-flex gap-2" style="max-width: 320px;">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm"
                       placeholder="Cari tahun ajaran...">
                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th>Periode</th>
                        <th class="text-center">Kelas</th>
                        <th class="text-center">Mapel</th>
                        <th>Status</th>
                        <th class="text-end" style="width:200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($years as $y)
                        <tr>
                            <td class="fw-semibold">{{ $y->name }}</td>
                            <td><span class="badge bg-info-subtle text-info-emphasis">{{ $y->semester }}</span></td>
                            <td class="small text-muted">
                                {{ $y->start_date->format('d M Y') }} — {{ $y->end_date->format('d M Y') }}
                            </td>
                            <td class="text-center">{{ $y->classes_count }}</td>
                            <td class="text-center">{{ $y->subjects_count }}</td>
                            <td>
                                @if ($y->is_active)
                                    <span class="badge bg-success-subtle text-success-emphasis">
                                        <i class="bi bi-check-circle me-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @unless ($y->is_active)
                                    <form method="POST" action="{{ route('admin.years.activate', $y) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success" title="Aktifkan">
                                            <i class="bi bi-check2"></i>
                                        </button>
                                    </form>
                                @endunless
                                <a href="{{ route('admin.years.edit', $y) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.years.destroy', $y) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus tahun ajaran {{ $y->name }} {{ $y->semester }}?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada tahun ajaran.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($years->hasPages())
            <div class="px-3 py-2 border-top">{{ $years->links() }}</div>
        @endif
    </div>
@endsection