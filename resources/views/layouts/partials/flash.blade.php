@php
    $messages = [];
    if (session('success')) $messages[] = ['type' => 'success', 'text' => session('success')];
    if (session('error'))   $messages[] = ['type' => 'danger',  'text' => session('error')];
    if (session('status'))  $messages[] = ['type' => 'info',    'text' => session('status')];
    if (session('warning')) $messages[] = ['type' => 'warning', 'text' => session('warning')];
@endphp

@foreach ($messages as $msg)
    <div class="alert alert-{{ $msg['type'] }} alert-dismissible fade show alert-auto-dismiss d-flex align-items-center"
         role="alert">
        <i class="bi bi-{{ $msg['type'] === 'success' ? 'check-circle-fill' : ($msg['type'] === 'danger' ? 'exclamation-octagon-fill' : ($msg['type'] === 'warning' ? 'exclamation-triangle-fill' : 'info-circle-fill')) }} me-2"></i>
        <div class="flex-grow-1">{{ $msg['text'] }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endforeach

{{-- Validasi error global (jika ada field yang gagal divalidasi di halaman non-form) --}}
@if ($errors->any() && !request()->routeIs('login'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="fw-semibold mb-1">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            Terjadi kesalahan pada input:
        </div>
        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif