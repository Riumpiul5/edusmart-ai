@extends('layouts.app')

@section('title', 'Pencarian: ' . $q)

@section('content')
    <div class="edu-page-header mb-4">
        <h1 class="edu-page-title">Hasil Pencarian</h1>
        <p class="edu-page-subtitle">
            Menampilkan hasil untuk: <strong class="text-primary">"{{ $q }}"</strong>
        </p>
    </div>

    @if(empty($q))
        <div class="edu-card">
            <div class="edu-empty">
                <i class="bi bi-search"></i>
                <p>Ketikkan kata kunci pada kolom pencarian di atas.</p>
            </div>
        </div>
    @else
        @php
            $totalResults = $materials->count() + $quizzes->count() + $announcements->count() + $users->count();
        @endphp

        @if($totalResults === 0)
            <div class="edu-card">
                <div class="edu-empty">
                    <i class="bi bi-file-earmark-x"></i>
                    <p>Tidak ada hasil yang ditemukan untuk "{{ $q }}". Coba gunakan kata kunci lain.</p>
                </div>
            </div>
        @else
            {{-- Navigasi Tab --}}
            <ul class="nav nav-tabs mb-3" id="searchTabs" role="tablist">
                @if($materials->isNotEmpty())
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold" id="materi-tab" data-bs-toggle="tab" data-bs-target="#materi" type="button" role="tab">
                            <i class="bi bi-journal-text me-1"></i> Materi <span class="badge bg-secondary ms-1">{{ $materials->count() }}</span>
                        </button>
                    </li>
                @endif

                @if($quizzes->isNotEmpty())
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $materials->isEmpty() ? 'active' : '' }} fw-semibold" id="quiz-tab" data-bs-toggle="tab" data-bs-target="#quiz" type="button" role="tab">
                            <i class="bi bi-ui-checks me-1"></i> Quiz <span class="badge bg-secondary ms-1">{{ $quizzes->count() }}</span>
                        </button>
                    </li>
                @endif

                @if($announcements->isNotEmpty())
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $materials->isEmpty() && $quizzes->isEmpty() ? 'active' : '' }} fw-semibold" id="pengumuman-tab" data-bs-toggle="tab" data-bs-target="#pengumuman" type="button" role="tab">
                            <i class="bi bi-megaphone me-1"></i> Pengumuman <span class="badge bg-secondary ms-1">{{ $announcements->count() }}</span>
                        </button>
                    </li>
                @endif

                @if($users->isNotEmpty())
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $materials->isEmpty() && $quizzes->isEmpty() && $announcements->isEmpty() ? 'active' : '' }} fw-semibold" id="pengguna-tab" data-bs-toggle="tab" data-bs-target="#pengguna" type="button" role="tab">
                            <i class="bi bi-people me-1"></i> Pengguna <span class="badge bg-secondary ms-1">{{ $users->count() }}</span>
                        </button>
                    </li>
                @endif
            </ul>

            {{-- Konten Tab --}}
            <div class="tab-content" id="searchTabsContent">
                
                {{-- Tab Materi --}}
                @if($materials->isNotEmpty())
                    <div class="tab-pane fade show active" id="materi" role="tabpanel">
                        <div class="row g-3">
                            @foreach($materials as $m)
                                <div class="col-md-6">
                                    <a href="{{ auth()->user()->isGuru() ? route('guru.materials.show', $m) : (auth()->user()->isSiswa() ? route('siswa.materials.show', $m) : '#') }}" class="text-decoration-none">
                                        <div class="edu-card h-100 hover-shadow">
                                            <div class="edu-card-body">
                                                <div class="small text-primary mb-1">{{ $m->subject->name ?? 'Umum' }}</div>
                                                <h3 class="h6 fw-bold text-dark">{{ $m->title }}</h3>
                                                <p class="text-muted small mb-0">{{ Str::limit($m->description, 80) }}</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Tab Quiz --}}
                @if($quizzes->isNotEmpty())
                    <div class="tab-pane fade {{ $materials->isEmpty() ? 'show active' : '' }}" id="quiz" role="tabpanel">
                        <div class="row g-3">
                            @foreach($quizzes as $qz)
                                <div class="col-md-6">
                                    <a href="{{ auth()->user()->isGuru() ? route('guru.quizzes.show', $qz) : (auth()->user()->isSiswa() ? route('siswa.quizzes.show', $qz) : '#') }}" class="text-decoration-none">
                                        <div class="edu-card h-100 hover-shadow">
                                            <div class="edu-card-body d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="small text-primary mb-1">{{ $qz->subject->name ?? 'Umum' }}</div>
                                                    <h3 class="h6 fw-bold text-dark mb-1">{{ $qz->title }}</h3>
                                                    <div class="text-muted small"><i class="bi bi-clock"></i> {{ $qz->duration_minutes }} menit</div>
                                                </div>
                                                <i class="bi bi-chevron-right text-muted"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Tab Pengumuman --}}
                @if($announcements->isNotEmpty())
                    <div class="tab-pane fade {{ $materials->isEmpty() && $quizzes->isEmpty() ? 'show active' : '' }}" id="pengumuman" role="tabpanel">
                        <div class="row g-3">
                            @foreach($announcements as $a)
                                <div class="col-12">
                                    <div class="edu-card">
                                        <div class="edu-card-body">
                                            <h3 class="h6 fw-bold text-dark">{{ $a->title }}</h3>
                                            <div class="text-muted small mb-2">
                                                Oleh: {{ $a->teacher->name ?? 'Sistem' }} • {{ $a->created_at->format('d M Y') }}
                                            </div>
                                            <p class="mb-0 small text-secondary">{{ Str::limit($a->content, 150) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Tab Pengguna (Hanya Admin) --}}
                @if($users->isNotEmpty())
                    <div class="tab-pane fade {{ $materials->isEmpty() && $quizzes->isEmpty() && $announcements->isEmpty() ? 'show active' : '' }}" id="pengguna" role="tabpanel">
                        <div class="edu-card">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $u)
                                            <tr>
                                                <td class="fw-semibold">{{ $u->name }}</td>
                                                <td class="small text-muted">{{ $u->email }}</td>
                                                <td><span class="badge bg-secondary text-capitalize">{{ $u->role }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        @endif
    @endif
@endsection

@push('styles')
<style>
    .hover-shadow { transition: box-shadow 0.2s, transform 0.2s; }
    .hover-shadow:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }
</style>
@endpush