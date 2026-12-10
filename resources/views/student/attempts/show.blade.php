@extends('layouts.app')

@section('title', 'Mengerjakan: ' . $quiz->title)

@push('styles')
<style>
    .edu-timer {
        position: sticky;
        top: 0;
        z-index: 100;
        background: var(--edu-secondary);
        color: #fff;
        padding: .6rem 1.2rem;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        box-shadow: 0 4px 16px rgba(23,37,84,.25);
    }
    .edu-timer.warning { background: #d97706; }
    .edu-timer.danger  { background: #dc2626; animation: pulse .8s infinite; }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .75; }
    }
    .edu-timer-time { font-size: 1.5rem; font-weight: 700; letter-spacing: .05em; }

    .edu-qnav a {
        display: inline-flex; align-items: center; justify-content: center;
        width: 36px; height: 36px; border-radius: 8px;
        margin: 2px; font-size: .85rem; font-weight: 600;
        text-decoration: none;
        background: #e5e7eb; color: var(--edu-secondary);
    }
    .edu-qnav a.answered { background: #2563EB; color: #fff; }
    .edu-qnav a.current  { outline: 3px solid #93c5fd; }

    .edu-question {
        border-left: 4px solid var(--edu-primary);
        padding-left: 1rem;
    }
    .edu-option-label {
        display: flex; align-items: flex-start; gap: .75rem;
        padding: .75rem 1rem;
        border: 1px solid var(--edu-border);
        border-radius: 10px;
        cursor: pointer;
        transition: all .15s;
    }
    .edu-option-label:hover { background: #f9fafb; border-color: #93c5fd; }
    .edu-option-label input { margin-top: .2rem; }
    .edu-option-label.selected {
        background: var(--edu-primary-light);
        border-color: var(--edu-primary);
    }

    .save-indicator { font-size: .75rem; color: #16a34a; opacity: 0; transition: opacity .2s; }
    .save-indicator.visible { opacity: 1; }
    .save-indicator.error { color: #dc2626; }
</style>
@endpush

@section('content')
    {{-- Timer bar (sticky) --}}
    <div class="edu-timer" id="timer-bar">
        <div>
            <div style="font-size:.8rem;opacity:.85;">{{ $quiz->title }}</div>
            <div style="font-size:.7rem;opacity:.7;">{{ $quiz->subject->name }}</div>
        </div>
        <div class="text-end">
            <div class="edu-timer-time" id="timer">--:--</div>
            <div style="font-size:.7rem;opacity:.75;">
                <span id="save-status" class="save-indicator">✓ Tersimpan</span>
            </div>
        </div>
    </div>

    <form id="attempt-form" method="POST" action="{{ route('siswa.attempts.submit', $attempt) }}">
        @csrf

        <div class="row g-3">
            {{-- Pertanyaan --}}
            <div class="col-lg-9 order-2 order-lg-1">
                @foreach ($questionData as $i => $item)
                    @php
                        $q = $item['question'];
                        $opts = $item['options'];
                        $saved = $savedAnswers->get($q->id);
                    @endphp
                    <div class="edu-card mb-3" id="q-{{ $q->id }}">
                        <div class="edu-card-body">
                            <div class="edu-question">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <span class="badge bg-primary text-white me-1">Soal {{ $i + 1 }}</span>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                            Bobot: {{ $q->weight }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mb-3">{!! nl2br(e($q->question_text)) !!}</div>

                                @if ($q->isShortAnswer())
                                    <input type="text"
                                           name="answers[{{ $q->id }}]"
                                           value="{{ $saved?->answer_text }}"
                                           class="form-control answer-input"
                                           data-question-id="{{ $q->id }}"
                                           data-type="short_answer"
                                           placeholder="Ketik jawaban Anda..."
                                           autocomplete="off">
                                @else
                                    @foreach ($opts as $opt)
                                        <label class="edu-option-label w-100 mb-2 {{ $saved?->selected_option_id == $opt->id ? 'selected' : '' }}">
                                            <input type="radio"
                                                   name="answers[{{ $q->id }}]"
                                                   value="{{ $opt->id }}"
                                                   class="form-check-input answer-input"
                                                   data-question-id="{{ $q->id }}"
                                                   data-type="option"
                                                   {{ $saved?->selected_option_id == $opt->id ? 'checked' : '' }}>
                                            <span>{{ $opt->option_text }}</span>
                                        </label>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Navigasi soal (sticky sidebar) --}}
            <div class="col-lg-3 order-1 order-lg-2">
                <div class="edu-card" style="position:sticky;top:100px;">
                    <div class="edu-card-header">
                        <h2 class="edu-card-title">Navigasi Soal</h2>
                    </div>
                    <div class="edu-card-body">
                        <div class="edu-qnav mb-3">
                            @foreach ($questionData as $i => $item)
                                @php
                                    $q = $item['question'];
                                    $answered = $savedAnswers->has($q->id) && (
                                        $savedAnswers->get($q->id)->selected_option_id || 
                                        $savedAnswers->get($q->id)->answer_text
                                    );
                                @endphp
                                <a href="#q-{{ $q->id }}"
                                   class="qnav-link {{ $answered ? 'answered' : '' }} {{ $i === 0 ? 'current' : '' }}"
                                   data-index="{{ $i }}">
                                    {{ $i + 1 }}
                                </a>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-3">
                            <span><span class="d-inline-block" style="width:10px;height:10px;background:#2563EB;border-radius:2px;"></span> Terjawab</span>
                            <span><span class="d-inline-block" style="width:10px;height:10px;background:#e5e7eb;border-radius:2px;"></span> Kosong</span>
                        </div>
                        <button type="submit" class="btn btn-success w-100"
                                onclick="return confirm('Kumpulkan jawaban sekarang? Anda tidak dapat mengubah jawaban setelah submit.');">
                            <i class="bi bi-send me-1"></i> Kumpulkan Jawaban
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    const attemptId = {{ $attempt->id }};
    const expiresAt = {{ $expiresAt }};           // timestamp ms (server)
    const serverNow = {{ $serverNow }};           // timestamp ms (server saat render)
    const clientAtRender = Date.now();
    const serverOffset = clientAtRender - serverNow; // selisih client-server

    const saveUrlBase = '{{ url("siswa/attempts/{$attempt->id}/answer") }}';
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const submitUrl = '{{ route('siswa.attempts.submit', $attempt) }}';
    const timerEl = document.getElementById('timer');
    const timerBar = document.getElementById('timer-bar');
    const saveStatus = document.getElementById('save-status');

    // ================= TIMER =================
    function tick() {
        const nowServer = Date.now() - serverOffset;
        const remaining = Math.max(0, Math.floor((expiresAt - nowServer) / 1000));

        const m = String(Math.floor(remaining / 60)).padStart(2, '0');
        const s = String(remaining % 60).padStart(2, '0');
        timerEl.textContent = `${m}:${s}`;

        timerBar.classList.remove('warning', 'danger');
        if (remaining <= 60) timerBar.classList.add('danger');
        else if (remaining <= 300) timerBar.classList.add('warning');

        if (remaining <= 0) {
            clearInterval(timerInterval);
            autoSubmit();
        }
    }

    function autoSubmit() {
        // Buat form submit otomatis dengan flag auto=1
        const form = document.getElementById('attempt-form');
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'auto';
        input.value = '1';
        form.appendChild(input);
        form.submit();
    }

    const timerInterval = setInterval(tick, 500);
    tick();

    // ================= AUTO-SAVE =================
    const saveTimers = {};
    function showStatus(text, isError = false) {
        saveStatus.textContent = text;
        saveStatus.classList.toggle('error', isError);
        saveStatus.classList.add('visible');
        setTimeout(() => saveStatus.classList.remove('visible'), 2000);
    }

    async function doSave(questionId, payload) {
        try {
            const res = await fetch(saveUrlBase, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ question_id: questionId, ...payload }),
            });

            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                throw new Error(err.message || 'Gagal menyimpan');
            }
            showStatus('✓ Tersimpan');
        } catch (e) {
            showStatus('⚠ Gagal menyimpan', true);
            console.error(e);
        }
    }

    function scheduleSave(el) {
        const qid = el.dataset.questionId;
        clearTimeout(saveTimers[qid]);
        saveTimers[qid] = setTimeout(() => {
            let payload;
            if (el.dataset.type === 'short_answer') {
                payload = { answer_text: el.value };
            } else {
                payload = { selected_option_id: parseInt(el.value) };
            }
            doSave(qid, payload);
        }, 500);
    }

    // Event: radio change → langsung save
    document.querySelectorAll('input[type=radio].answer-input').forEach(el => {
        el.addEventListener('change', function () {
            // update visual
            document.querySelectorAll(`input[name="answers[${this.dataset.questionId}]"]`).forEach(r => {
                r.closest('.edu-option-label').classList.remove('selected');
            });
            this.closest('.edu-option-label').classList.add('selected');

            // update nav state
            updateNavState(this.dataset.questionId, true);
            scheduleSave(this);
        });
    });

    // Event: text input → debounced save
    document.querySelectorAll('input[type=text].answer-input').forEach(el => {
        el.addEventListener('input', function () {
            const hasValue = this.value.trim().length > 0;
            updateNavState(this.dataset.questionId, hasValue);
            scheduleSave(this);
        });
    });

    // Update navigasi "Terjawab" state
    function updateNavState(qid, answered) {
        const qEl = document.getElementById('q-' + qid);
        if (!qEl) return;
        const idx = [...document.querySelectorAll('.edu-card[id^="q-"]')].indexOf(qEl);
        const nav = document.querySelectorAll('.edu-qnav a')[idx];
        if (nav) nav.classList.toggle('answered', answered);
    }

    // Update nav "current" based on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const idx = [...document.querySelectorAll('.edu-card[id^="q-"]')].indexOf(entry.target);
                document.querySelectorAll('.edu-qnav a').forEach((a, i) => {
                    a.classList.toggle('current', i === idx);
                });
            }
        });
    }, { rootMargin: '-30% 0px -60% 0px' });
    document.querySelectorAll('.edu-card[id^="q-"]').forEach(el => observer.observe(el));

    // ================= WARNING BEFORE UNLOAD =================
    window.addEventListener('beforeunload', function (e) {
        // Bila belum submit, cegah user accident close
        const status = document.getElementById('attempt-form');
        if (status) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
})();
</script>
@endpush