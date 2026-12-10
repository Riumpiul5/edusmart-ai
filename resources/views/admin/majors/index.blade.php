@extends('layouts.app')

@section('title', 'Data Jurusan')

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Data Jurusan</h1>
            <p class="edu-page-subtitle">Kelola jurusan yang tersedia di sekolah.</p>
        </div>
        <a href="{{ route('admin.majors.create') }}" class="btn btn-edu-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Jurusan
        </a>
    </div>

    <div class="edu-card">
        <div class="edu-card-header">
            <h2 class="edu-card-title"><i class="bi bi-building me-1 text-primary"></i> Total: {{ $majors->total() }}</h2>
            <form method="GET" class="d-flex gap-2" style="max-width: 400px;">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm"
                       placeholder="Cari nama atau kode...">
                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Jurusan</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Kelas</th>
                        <th class="text-end" style="width:150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($majors as $m)
                        <tr>
                            <td><code class="fw-semibold">{{ $m->code }}</code></td>
                            <td class="fw-semibold">{{ $m->name }}</td>
                            <td class="small text-muted">{{ Str::limit($m->description, 80) ?: '—' }}</td>
                            <td class="text-center"><span class="badge bg-primary-subtle text-primary-emphasis">{{ $m->classes_count }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.majors.edit', $m) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.majors.destroy', $m) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus jurusan {{ $m->name }}?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada jurusan.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($majors->hasPages())
            <div class="px-3 py-2 border-top">{{ $majors->links() }}</div>
        @endif
    </div>
@endsection