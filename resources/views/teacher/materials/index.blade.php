@extends('layouts.app')

@section('title', 'Materi Pembelajaran')

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Materi Pembelajaran</h1>
            <p class="edu-page-subtitle">Kelola materi yang Anda ajarkan.</p>
        </div>
        <a href="{{ route('guru.materials.create') }}" class="btn btn-edu-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Materi
        </a>
    </div>

    <div class="edu-card">
        <div class="edu-card-header flex-wrap gap-2">
            <h2 class="edu-card-title">
                <i class="bi bi-journal-text me-1 text-primary"></i>
                Total: {{ $materials->total() }}
            </h2>
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm"
                       placeholder="Cari judul materi..." style="max-width: 220px;">
                <select name="subject" class="form-select form-select-sm" style="max-width: 220px;">
                    <option value="">Semua Mapel</option>
                    @foreach ($subjects as $s)
                        <option value="{{ $s->id }}" @selected($subjectId == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Mata Pelajaran</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th class="text-end" style="width:220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($materials as $m)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $m->title }}</div>
                                <div class="text-muted" style="font-size:.75rem;">
                                    {{ Str::limit($m->description, 80) ?: '—' }}
                                </div>
                            </td>
                            <td class="small">{{ $m->subject->name ?? '—' }}</td>
                            <td>
                                @if ($m->hasFile())
                                    @php
                                        $fileIcon = match ($m->file_type) {
                                            'pdf' => 'file-earmark-pdf',
                                            'docx' => 'file-earmark-word',
                                            'pptx' => 'file-earmark-ppt',
                                            'image' => 'file-earmark-image',
                                            default => 'file-earmark',
                                        };
                                    @endphp
                                    <i class="bi bi-{{ $fileIcon }} text-primary"></i>
                                    <span class="small text-muted">{{ $m->file_size_for_humans }}</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                @if ($m->is_published)
                                    <span class="badge bg-success-subtle text-success-emphasis">Publik</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Draft</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $m->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('guru.materials.show', $m) }}" class="btn btn-outline-secondary" title="Preview">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('guru.materials.edit', $m) }}" class="btn btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('guru.materials.toggle', $m) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-outline-warning"
                                                title="{{ $m->is_published ? 'Tarik dari publikasi' : 'Publikasikan' }}">
                                            <i class="bi bi-{{ $m->is_published ? 'eye-slash' : 'send' }}"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('guru.materials.destroy', $m) }}" class="d-inline"
                                          onsubmit="return confirm('Hapus materi {{ $m->title }}? File akan terhapus permanen.');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada materi. Klik "Tambah Materi" untuk memulai.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($materials->hasPages())
            <div class="px-3 py-2 border-top">{{ $materials->links() }}</div>
        @endif
    </div>
@endsection