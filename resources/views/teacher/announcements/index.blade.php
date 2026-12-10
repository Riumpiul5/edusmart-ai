@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Pengumuman</h1>
            <p class="edu-page-subtitle">Kelola informasi dan pengumuman untuk siswa Anda.</p>
        </div>
        <a href="{{ route('guru.announcements.create') }}" class="btn btn-edu-primary">
            <i class="bi bi-plus-lg me-1"></i> Buat Pengumuman
        </a>
    </div>

    <div class="edu-card">
        <div class="edu-card-header">
            <h2 class="edu-card-title">
                <i class="bi bi-megaphone-fill me-1 text-primary"></i> Total: {{ $announcements->total() }}
            </h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Judul & Isi</th>
                        <th>Target</th>
                        <th>Tanggal</th>
                        <th class="text-end" style="width:100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($announcements as $a)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $a->title }}</div>
                                <div class="text-muted small">{{ Str::limit($a->content, 100) }}</div>
                            </td>
                            <td class="small">
                                @if($a->schoolClass)
                                    <span class="badge bg-info-subtle text-info-emphasis">Kelas: {{ $a->schoolClass->name }}</span>
                                @endif
                                @if($a->subject)
                                    <span class="badge bg-primary-subtle text-primary-emphasis">Mapel: {{ $a->subject->name }}</span>
                                @endif
                                @if(!$a->class_id && !$a->subject_id)
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Global</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $a->created_at->format('d M Y H:i') }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('guru.announcements.destroy', $a) }}" class="d-inline" onsubmit="return confirm('Hapus pengumuman ini?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($announcements->hasPages())
            <div class="px-3 py-2 border-top">{{ $announcements->links() }}</div>
        @endif
    </div>
@endsection