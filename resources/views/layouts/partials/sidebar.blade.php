@php
    $user = auth()->user();
    $role = $user->role;

    /**
     * Struktur menu per role.
     * Jika 'route' belum terdaftar di Route::has(), item otomatis menjadi disabled
     * dengan badge "Soon" sampai tahap berikutnya mengimplementasikannya.
     */
       $menus = [
        'admin' => [
            ['section' => 'Utama'],
            ['label' => 'Dashboard',           'icon' => 'bi-speedometer2', 'route' => 'admin.dashboard'],
            ['section' => 'Manajemen Data'],
            ['label' => 'Data Guru',           'icon' => 'bi-person-video3',   'route' => 'admin.users.guru'],
            ['label' => 'Data Siswa',          'icon' => 'bi-people-fill',     'route' => 'admin.users.siswa'],
            ['label' => 'Data Kelas',          'icon' => 'bi-diagram-3-fill',  'route' => 'admin.classes.index'],
            ['label' => 'Data Jurusan',        'icon' => 'bi-building',        'route' => 'admin.majors.index'],
            ['label' => 'Mata Pelajaran',      'icon' => 'bi-book-fill',       'route' => 'admin.subjects.index'],
            ['label' => 'Tahun Ajaran',        'icon' => 'bi-calendar3',       'route' => 'admin.years.index'],
            ['section' => 'Sistem'],
            ['label' => 'Laporan',             'icon' => 'bi-file-earmark-bar-graph', 'route' => 'admin.reports.index'],
            ['label' => 'Log Aktivitas',       'icon' => 'bi-clock-history',   'route' => 'admin.logs.index'],
            ['label' => 'Pengaturan',          'icon' => 'bi-gear-fill',       'route' => 'admin.settings.index'],
        ],

        'guru' => [
            ['section' => 'Utama'],
            ['label' => 'Dashboard',           'icon' => 'bi-speedometer2',      'route' => 'guru.dashboard'],
            ['section' => 'Pembelajaran'],
            ['label' => 'Materi Pembelajaran', 'icon' => 'bi-journal-text',      'route' => 'guru.materials.index'],
            ['label' => 'Kelola Quiz',         'icon' => 'bi-ui-checks',         'route' => 'guru.quizzes.index'],
            ['label' => 'Bank Soal',           'icon' => 'bi-collection-fill',   'route' => 'guru.question-banks.index'],
            ['section' => 'Penilaian'],
            ['label' => 'Hasil Quiz',          'icon' => 'bi-check2-square',     'route' => 'guru.results.index'],
            ['label' => 'Leaderboard',         'icon' => 'bi-trophy-fill',       'route' => 'guru.leaderboard.index'],
            ['label' => 'Laporan',             'icon' => 'bi-file-earmark-bar-graph', 'route' => 'guru.reports.index'],
            ['section' => 'Komunikasi'],
            ['label' => 'Pengumuman',          'icon' => 'bi-megaphone-fill',    'route' => 'guru.announcements.index'],
            ['label' => 'Profil',              'icon' => 'bi-person-circle',     'route' => 'profile.show'],
        ],

        'siswa' => [
            ['section' => 'Utama'],
            ['label' => 'Dashboard',           'icon' => 'bi-speedometer2',      'route' => 'siswa.dashboard'],
            ['section' => 'Pembelajaran'],
            ['label' => 'Materi Belajar',      'icon' => 'bi-journal-text',      'route' => 'siswa.materials.index'],
            ['label' => 'Quiz Tersedia',       'icon' => 'bi-ui-checks',         'route' => 'siswa.quizzes.index'],
            ['label' => 'Riwayat Quiz',        'icon' => 'bi-clock-history',     'route' => 'siswa.history.index'],
            ['label' => 'Lencana Saya',        'icon' => 'bi-award-fill',        'route' => 'siswa.badges.index'],
            ['section' => 'Peringkat & Bantuan'],
            ['label' => 'Leaderboard',         'icon' => 'bi-trophy-fill',       'route' => 'siswa.leaderboard.index'],
            ['label' => 'Pengumuman',          'icon' => 'bi-megaphone-fill',    'route' => 'siswa.announcements.index'],
            ['label' => 'EduBot AI',           'icon' => 'bi-robot',             'route' => 'siswa.ai.chat'],
            ['label' => 'Profil',              'icon' => 'bi-person-circle',     'route' => 'profile.show'],
        ],
    ];

    $currentMenu = $menus[$role] ?? [];
@endphp

<aside class="offcanvas-lg offcanvas-start edu-sidebar"
       tabindex="-1"
       id="appSidebar"
       aria-labelledby="appSidebarLabel">

    {{-- Header (brand) --}}
    <div class="offcanvas-header edu-sidebar-header">
        <a href="{{ route('home') }}" class="edu-brand" id="appSidebarLabel">
            <i class="bi bi-mortarboard-fill"></i>
            <div>
                <div>EduSmart AI</div>
                <div class="edu-brand-sub">Sistem Pembelajaran</div>
            </div>
        </a>
        <button type="button"
                class="btn-close btn-close-white d-lg-none"
                data-bs-dismiss="offcanvas"
                aria-label="Tutup menu"></button>
    </div>

    {{-- Navigation --}}
    <nav class="offcanvas-body edu-sidebar-nav d-flex flex-column p-0">
        <ul class="list-unstyled m-0">
            @foreach ($currentMenu as $item)
                @if (isset($item['section']))
                    <li class="edu-nav-section">{{ $item['section'] }}</li>
                @else
                    @php
                        $hasRoute = !empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route']);
                        $isActive = $hasRoute && request()->routeIs($item['route'] . '*');
                    @endphp

                    <li class="edu-nav-item">
                        @if ($hasRoute)
                            <a href="{{ route($item['route']) }}"
                               class="edu-nav-link {{ $isActive ? 'active' : '' }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @else
                            <span class="edu-nav-link disabled"
                                  title="Fitur ini akan tersedia di tahap berikutnya">
                                <i class="bi {{ $item['icon'] }}"></i>
                                <span>{{ $item['label'] }}</span>
                                <span class="edu-badge-soon">Soon</span>
                            </span>
                        @endif
                    </li>
                @endif
            @endforeach
        </ul>
    </nav>
</aside>