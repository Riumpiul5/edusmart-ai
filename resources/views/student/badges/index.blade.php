@extends('layouts.app')
@section('title', 'Lencana Saya')
@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Lencana Pencapaian</h1>
        <p class="edu-page-subtitle">Koleksi badge yang berhasil Anda raih.</p>
    </div>
    <div class="row g-3">
        @forelse($badges as $b)
            <div class="col-md-4 col-6">
                <div class="edu-card text-center py-4">
                    <i class="bi {{ $b->icon ?? 'bi-award' }} text-warning" style="font-size:3rem;"></i>
                    <h3 class="h6 mt-2 fw-bold">{{ $b->name }}</h3>
                    <p class="small text-muted mb-1">{{ $b->description }}</p>
                   <div class="small text-muted" style="font-size:0.7rem;">
                    Diraih: {{ $b->pivot->awarded_at ? \Carbon\Carbon::parse($b->pivot->awarded_at)->format('d M Y') : '-' }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="edu-card"><div class="edu-empty"><i class="bi bi-award"></i><p>Belum ada badge. Kumpulkan nilai 100 untuk mendapatkannya!</p></div></div>
            </div>
        @endforelse
    </div>
@endsection