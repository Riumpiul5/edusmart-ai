@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="edu-page-header">
        <h1 class="edu-page-title">Profil Saya</h1>
        <p class="edu-page-subtitle">Informasi akun Anda di EduSmart AI.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="edu-card text-center">
                <div class="edu-card-body py-4">
                    <img src="{{ $user->avatar_url }}"
                         alt="{{ $user->name }}"
                         class="rounded-circle mb-3"
                         width="100" height="100"
                         style="object-fit:cover;">
                    <h2 class="h5 mb-1">{{ $user->name }}</h2>
                    <div class="text-muted small mb-2">{{ $user->email }}</div>
                    <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'guru' ? 'success' : 'primary') }}-subtle text-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'guru' ? 'success' : 'primary') }}-emphasis text-capitalize">
                        {{ $user->role }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="edu-card">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">
                        <i class="bi bi-person-lines-fill me-1 text-primary"></i> Data Akun
                    </h2>
                </div>
                <div class="edu-card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3 text-muted small">Nama</dt>
                        <dd class="col-sm-9">{{ $user->name }}</dd>

                        <dt class="col-sm-3 text-muted small">Email</dt>
                        <dd class="col-sm-9">{{ $user->email }}</dd>

                        <dt class="col-sm-3 text-muted small">Role</dt>
                        <dd class="col-sm-9 text-capitalize">{{ $user->role }}</dd>

                        @if ($user->nip)
                            <dt class="col-sm-3 text-muted small">NIP</dt>
                            <dd class="col-sm-9">{{ $user->nip }}</dd>
                        @endif

                        @if ($user->nis)
                            <dt class="col-sm-3 text-muted small">NIS</dt>
                            <dd class="col-sm-9">{{ $user->nis }}</dd>
                        @endif

                        @if ($user->phone)
                            <dt class="col-sm-3 text-muted small">Telepon</dt>
                            <dd class="col-sm-9">{{ $user->phone }}</dd>
                        @endif

                        <dt class="col-sm-3 text-muted small">Status</dt>
                        <dd class="col-sm-9">
                            @if ($user->is_active)
                                <span class="badge bg-success-subtle text-success-emphasis">Aktif</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger-emphasis">Nonaktif</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>

            <div class="mt-3 text-end">
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-danger">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection