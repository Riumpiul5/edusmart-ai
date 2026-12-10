@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Mata Pelajaran</h1>
            <p class="edu-page-subtitle">Kelola mata pelajaran dan guru pengampu.</p>
        </div>
        <a href="{{ route('admin.subjects.create') }}" class="btn btn-edu-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mapel
        </a>
    </div>

    <div class="edu-card">
        <div class="edu-card-header flex-wrap gap-2">
            <h2 class="edu-card-title"><i class="bi bi-book-fill me-1 text-primary"></i> Total: {{ $subjects->total() }}</h2>
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm"
                       placeholder="Cari nama atau kode..." style="max-width: 220px;">
                <select name="year" class="form-select form-select-sm" style="max-width: 200px;">
                    <option value="">Semua Tahun Ajaran</option>
                    @foreach ($years as $y)
                        <option value="{{ $y->id }}" @selected($yearId == $y->id)>{{ $y->name }} — {{ $y->semester }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Mapel</th>
                        <th>Guru Pengampu</th>
                        <th>Tahun Ajaran</th>
                        <th class="text-center">Kelas</th>
                        <th class="text-center">Materi</th>
                        <th class="text-center">Quiz</th>
                        <th class="text-end" style="width:150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subjects as $s)
                        <tr>
                            <td><code>{{ $s->code }}</code></td>
                            <td class="fw-semibold">{{ $s->name }}</td>
                            <td class="small">{{ $s->teacher->name ?? '—' }}</td>
                            <td class="small">{{ $s->academicYear->name ?? '—' }} ({{ $s->academicYear->semester ?? '-' }})</td>
                            <td class="text-center"><span class="badge bg-info-subtle text-info-emphasis">{{ $s->classes_count }}</span></td>
                            <td class="text-center">{{ $s->materials_count }}</td>
                            <td class="text-center">{{ $s->quizzes_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.subjects.edit', $s) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.subjects.destroy', $s) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus mapel {{ $s->name }}?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada mata pelajaran.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($subjects->hasPages())
            <div class="px-3 py-2 border-top">{{ $subjects->links() }}</div>
        @endif
    </div>
@endsection