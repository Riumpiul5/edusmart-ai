@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Pengumuman</h1>
        <p class="edu-page-subtitle">Informasi terbaru dari guru Anda.</p>
    </div>

    <div class="row g-3">
        @forelse ($announcements as $a)
            <div class="col-12">
                <div class="edu-card">
                    <div class="edu-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h2 class="h5 fw-bold mb-0 text-primary">{{ $a->title }}</h2>
                            <span class="text-muted small"><i class="bi bi-clock"></i> {{ $a->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="small mb-3 text-muted">
                            Oleh: <strong>{{ $a->teacher->name }}</strong>
                            @if($a->subject) | Mapel: {{ $a->subject->name }} @endif
                        </div>
                        <div class="bg-light p-3 rounded" style="line-height:1.6;">
                            {!! nl2br(e($a->content)) !!}
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="edu-card">
                    <div class="edu-empty">
                        <i class="bi bi-megaphone"></i>
                        <p>Belum ada pengumuman untuk saat ini.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($announcements->hasPages())
        <div class="mt-3 d-flex justify-content-center">{{ $announcements->links() }}</div>
    @endif
@endsection