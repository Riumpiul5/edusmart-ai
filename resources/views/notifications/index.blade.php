@extends('layouts.app')

@section('title', 'Semua Notifikasi')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Notifikasi</h1>
        <p class="edu-page-subtitle">Riwayat pemberitahuan sistem.</p>
    </div>

    <div class="edu-card">
        <div class="edu-card-body p-0">
            @forelse ($notifications as $notif)
                <div class="p-3 border-bottom {{ $notif->read_at ? '' : 'bg-primary-subtle' }}">
                    <div class="d-flex justify-content-between">
                        <div class="fw-bold">{{ $notif->title }}</div>
                        <div class="small text-muted">{{ $notif->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="small mb-2">{{ $notif->message }}</div>
                    @if(isset($notif->data['url']))
                        <a href="{{ $notif->data['url'] }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                    @endif
                </div>
            @empty
                <div class="edu-empty">
                    <i class="bi bi-bell-slash"></i>
                    <p>Tidak ada notifikasi.</p>
                </div>
            @endforelse
        </div>
        @if($notifications->hasPages())
            <div class="px-3 py-2 border-top">{{ $notifications->links() }}</div>
        @endif
    </div>
@endsection