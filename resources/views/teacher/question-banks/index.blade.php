@extends('layouts.app')

@section('title', 'Bank Soal')

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Bank Soal</h1>
            <p class="edu-page-subtitle">Simpan soal untuk digunakan kembali di quiz lain.</p>
        </div>
        <a href="{{ route('guru.question-banks.create') }}" class="btn btn-edu-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Soal
        </a>
    </div>

    <div class="edu-card">
        <div class="edu-card-header flex-wrap gap-2">
            <h2 class="edu-card-title">
                <i class="bi bi-collection-fill me-1 text-primary"></i> Total: {{ $banks->total() }}
            </h2>
            <form method="GET" class="d-flex flex-wrap gap-2">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm"
                       placeholder="Cari pertanyaan..." style="max-width: 220px;">
                <select name="subject" class="form-select form-select-sm" style="max-width: 180px;">
                    <option value="">Semua Mapel</option>
                    @foreach ($subjects as $s)
                        <option value="{{ $s->id }}" @selected($subjectId == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
                <select name="type" class="form-select form-select-sm" style="max-width: 160px;">
                    <option value="">Semua Tipe</option>
                    <option value="multiple_choice" @selected($type === 'multiple_choice')>Pilihan Ganda</option>
                    <option value="true_false" @selected($type === 'true_false')>Benar/Salah</option>
                    <option value="short_answer" @selected($type === 'short_answer')>Isian Singkat</option>
                </select>
                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px;">Tipe</th>
                        <th>Pertanyaan</th>
                        <th>Mapel</th>
                        <th class="text-center">Bobot</th>
                        <th class="text-end" style="width:150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($banks as $b)
                        @php
                            $typeBadge = match ($b->type) {
                                'multiple_choice' => ['PG', 'primary'],
                                'true_false' => ['B/S', 'info'],
                                'short_answer' => ['Isian', 'warning'],
                                default => ['?', 'secondary'],
                            };
                        @endphp
                        <tr>
                            <td><span class="badge bg-{{ $typeBadge[1] }}-subtle text-{{ $typeBadge[1] }}-emphasis">{{ $typeBadge[0] }}</span></td>
                            <td>
                                <div class="small">{{ Str::limit($b->question_text, 100) }}</div>
                            </td>
                            <td class="small">{{ $b->subject->name ?? '—' }}</td>
                            <td class="text-center">{{ $b->weight }}</td>
                            <td class="text-end">
                                <a href="{{ route('guru.question-banks.edit', $b) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('guru.question-banks.destroy', $b) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus soal ini dari bank soal?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada soal di bank soal.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($banks->hasPages())
            <div class="px-3 py-2 border-top">{{ $banks->links() }}</div>
        @endif
    </div>
@endsection