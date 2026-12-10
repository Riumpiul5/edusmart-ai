@php
    $user = auth()->user();
    $unreadCount = $user->unreadNotifications()->count();
    $notifications = $user->notifications()->latest()->take(5)->get();
@endphp

<header class="edu-navbar">
    <button class="edu-navbar-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar">
        <i class="bi bi-list"></i>
    </button>

    {{-- Global Search --}}
    <form method="GET" action="{{ route('search') }}" class="d-none d-md-block ms-2" style="max-width:300px; width:100%;">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="search" name="q" class="form-control border-start-0 bg-light" placeholder="Cari materi, quiz..." value="{{ request('q') }}">
        </div>
    </form>

    <div class="ms-auto d-flex align-items-center gap-2">
        {{-- Notifikasi Dropdown --}}
        <div class="dropdown">
            <button class="edu-navbar-btn" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                <i class="bi bi-bell"></i>
                @if ($unreadCount > 0)
                    <span class="badge bg-danger rounded-pill">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow" style="width: 320px; padding:0;">
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light">
                    <span class="fw-bold small">Notifikasi</span>
                    @if($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-link btn-sm p-0 text-decoration-none" style="font-size:.75rem;">Tandai semua dibaca</button>
                        </form>
                    @endif
                </div>
                <div style="max-height: 300px; overflow-y: auto;">
                    @forelse($notifications as $notif)
                        <a href="{{ $notif->data['url'] ?? '#' }}" class="dropdown-item py-2 border-bottom {{ $notif->read_at ? 'opacity-75' : 'bg-primary-subtle' }}" style="white-space: normal;">
                            <div class="fw-semibold small">{{ $notif->title }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $notif->message }}</div>
                            <div class="text-muted mt-1" style="font-size:.65rem;">{{ $notif->created_at->diffForHumans() }}</div>
                        </a>
                    @empty
                        <div class="text-center text-muted py-3 small">Tidak ada notifikasi baru.</div>
                    @endforelse
                </div>
                <div class="text-center border-top py-1">
                    <a href="{{ route('notifications.index') }}" class="small text-decoration-none">Lihat Semua</a>
                </div>
            </div>
        </div>

        {{-- User Dropdown --}}
        <div class="dropdown">
            <button class="edu-user-btn border-0" type="button" data-bs-toggle="dropdown">
                <img src="{{ $user->avatar_url }}" alt="Avatar" class="edu-user-avatar">
                <div class="d-none d-md-block text-start">
                    <div class="edu-user-name">{{ Str::limit($user->name, 15) }}</div>
                    <div class="edu-user-role text-capitalize">{{ $user->role }}</div>
                </div>
                <i class="bi bi-chevron-down ms-1" style="font-size:.7rem;color:var(--edu-muted);"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person me-2"></i> Profil Saya</a></li>
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2"></i> Pengaturan Akun</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>