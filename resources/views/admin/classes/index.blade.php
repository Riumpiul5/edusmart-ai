@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Data Kelas</h1>
            <p class="edu-page-subtitle">Kelola kelas per tahun ajaran.</p>
        </div>
        <a href="{{ route('admin.classes.create') }}" class="btn btn-edu-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
        </a>
    </div>

    <div class="edu-card">
        <div class="edu-card-header flex-wrap gap-2">
            <h2 class="edu-card-title"><i class="bi bi-diagram-3-fill me-1 text-primary"></i> Total: {{ $classes->total() }}</h2>
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm"
                       placeholder="Cari nama kelas..." style="max-width: 220px;">
                <select name="year" class="form-select form-select-sm" style="max-width: 200px;">
                    <option value="">Semua Tahun Ajaran</option>
                    @foreach ($years as $y)
                        <option value="{{ $y->id }}" @selected($yearId == $y->id)>
                            {{ $y->name }} — {{ $y->semester }}
                        </option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Jurusan</th>
                        <th>Tahun Ajaran</th>
                        <th>Wali Kelas</th>
                        <th class="text-center">Siswa</th>
                        <th class="text-end" style="width:150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classes as $c)
                        <tr>
                            <td class="fw-semibold">{{ $c->name }}</td>
                            <td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $c->level }}</span></td>
                            <td>{{ $c->major->name ?? '—' }}</td>
                            <td class="small">{{ $c->academicYear->name ?? '—' }} ({{ $c->academicYear->semester ?? '-' }})</td>
                            <td class="small">{{ $c->homeroomTeacher->name ?? '—' }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary-emphasis">{{ $c->students_count }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.classes.edit', $c) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.classes.destroy', $c) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus kelas {{ $c->name }}?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada kelas.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($classes->hasPages())
            <div class="px-3 py-2 border-top">{{ $classes->links() }}</div>
        @endif
    </div>
@endsection