@extends('layouts.app')

@section('title', 'Data ' . ucfirst($role))

@section('content')
    <div class="edu-page-header d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="edu-page-title">Data {{ ucfirst($role) }}</h1>
            <p class="edu-page-subtitle">Kelola akun {{ $role }} EduSmart AI.</p>
        </div>
        <a href="{{ route('admin.users.create', $role) }}" class="btn btn-edu-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah {{ ucfirst($role) }}
        </a>
    </div>

    <div class="edu-card">
        <div class="edu-card-header">
            <h2 class="edu-card-title">
                <i class="bi bi-people-fill me-1 text-primary"></i>
                Total: {{ $users->total() }} {{ $role }}
            </h2>
            <form method="GET" class="d-flex gap-2" style="max-width: 400px;">
                <input type="search" name="q" value="{{ $search }}"
                       class="form-control form-control-sm"
                       placeholder="Cari nama, email, atau {{ $role === 'guru' ? 'NIP' : 'NIS' }}...">
                <button class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:56px;">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>{{ $role === 'guru' ? 'NIP' : 'NIS' }}</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th class="text-end" style="width:180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td class="text-muted small">
                                {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $u->avatar_url }}" class="edu-user-avatar" width="32" height="32" alt="">
                                    <span class="fw-semibold">{{ $u->name }}</span>
                                </div>
                            </td>
                            <td class="small">{{ $u->email }}</td>
                            <td class="small"><code>{{ $role === 'guru' ? $u->nip : $u->nis }}</code></td>
                            <td class="small">{{ $u->phone ?? '—' }}</td>
                            <td>
                                @if ($u->is_active)
                                    <span class="badge bg-success-subtle text-success-emphasis">Aktif</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger-emphasis">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.users.edit', [$role, $u->id]) }}"
                                       class="btn btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST"
                                          action="{{ route('admin.users.toggle', [$role, $u->id]) }}"
                                          class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-outline-warning"
                                                title="{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="bi bi-{{ $u->is_active ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>
                                    <form method="POST"
                                          action="{{ route('admin.users.destroy', [$role, $u->id]) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus pengguna {{ $u->name }}?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada {{ $role }}. Klik "Tambah {{ ucfirst($role) }}" untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-3 py-2 border-top">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection