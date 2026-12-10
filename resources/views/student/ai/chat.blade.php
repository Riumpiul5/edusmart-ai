@extends('layouts.app')

@section('title', 'EduBot AI')

@push('styles')
<!-- Tambahkan CSS untuk Highlight.js (Tema terang) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-light.min.css">
<style>
    .chat-container {
        height: calc(100vh - 160px);
        display: flex;
        flex-direction: column;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--edu-border);
        background: #fff;
    }
    .chat-header {
        background: var(--edu-secondary);
        color: #fff;
        padding: 1rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .chat-box {
        flex-grow: 1;
        overflow-y: auto;
        padding: 1.5rem;
        background: #f9fafb;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        scroll-behavior: smooth;
    }
    .chat-bubble {
        max-width: 85%;
        padding: .85rem 1.15rem;
        border-radius: 12px;
        font-size: .9rem;
        line-height: 1.6;
    }
    .chat-user {
        align-self: flex-end;
        background: var(--edu-primary);
        color: #fff;
        border-bottom-right-radius: 2px;
    }
    .chat-ai {
        align-self: flex-start;
        background: #fff;
        color: var(--edu-text);
        border: 1px solid var(--edu-border);
        border-bottom-left-radius: 2px;
        box-shadow: 0 1px 2px rgba(0,0,0,.05);
        width: 100%; /* AI bubble sedikit lebih lebar */
    }
    
    /* Styling Markdown di dalam Chat AI */
    .chat-ai p { margin-bottom: .5rem; }
    .chat-ai p:last-child { margin-bottom: 0; }
    .chat-ai ul, .chat-ai ol { padding-left: 1.2rem; margin-bottom: .5rem; }
    .chat-ai pre { background: #f1f5f9; padding: .75rem; border-radius: 6px; overflow-x: auto; margin-top: .5rem; margin-bottom: .5rem; position: relative; border: 1px solid #e2e8f0;}
    .chat-ai code { font-family: monospace; font-size: .85rem; }
    .chat-ai :not(pre) > code { color: #db2777; background: #fdf2f8; padding: .1rem .3rem; border-radius: 4px; }
    
    /* Tombol Copy Code */
    .copy-code-btn {
        position: absolute;
        top: 5px;
        right: 5px;
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        padding: 2px 8px;
        font-size: .7rem;
        cursor: pointer;
        color: #64748b;
    }
    .copy-code-btn:hover { background: #f1f5f9; color: #0f172a; }

    .chat-input-area {
        padding: 1rem;
        background: #fff;
        border-top: 1px solid var(--edu-border);
    }
    
    /* Textarea Auto-resize */
    .chat-textarea {
        resize: none;
        max-height: 120px;
        overflow-y: auto;
        border-radius: 20px !important;
    }
    
    /* Typing Indicator */
    .typing-indicator {
        display: none;
        align-items: center;
        gap: 4px;
        padding: .75rem 1.25rem;
        background: #fff;
        border: 1px solid var(--edu-border);
        border-radius: 12px;
        border-bottom-left-radius: 2px;
        align-self: flex-start;
        width: fit-content;
    }
    .typing-indicator span {
        width: 6px; height: 6px; background: #9ca3af; border-radius: 50%;
        animation: bounce 1.4s infinite ease-in-out both;
    }
    .typing-indicator span:nth-child(1) { animation-delay: -0.32s; }
    .typing-indicator span:nth-child(2) { animation-delay: -0.16s; }
    @keyframes bounce { 0%, 80%, 100% { transform: scale(0); } 40% { transform: scale(1); } }

    /* Suggestion Chips */
    .suggestion-chips { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: .5rem; }
    .suggestion-chip {
        background: #eff6ff; border: 1px solid #bfdbfe; color: var(--edu-primary);
        padding: .4rem .8rem; border-radius: 20px; font-size: .8rem; cursor: pointer;
        transition: all .2s;
    }
    .suggestion-chip:hover { background: var(--edu-primary); color: #fff; }
</style>
@endpush

@section('content')
    <div class="row g-3">
        {{-- Sidebar Konteks (Sembunyikan di HP) --}}
        <div class="col-lg-3 d-none d-lg-block">
            <div class="edu-card mb-3">
                <div class="edu-card-header">
                    <h2 class="edu-card-title">Konteks Belajar</h2>
                </div>
                <div class="edu-card-body">
                    <p class="small text-muted mb-2">Pilih mata pelajaran agar EduBot memberikan jawaban yang lebih relevan.</p>
                    <select id="context-subject-desktop" class="form-select form-select-sm mb-3 subject-selector">
                        <option value="">— Umum (Semua Mapel) —</option>
                        @foreach ($subjects as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                    <hr>
                    <form method="POST" action="{{ route('siswa.ai.clear') }}" onsubmit="return confirm('Hapus semua riwayat obrolan ini?');">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm w-100">
                            <i class="bi bi-trash me-1"></i> Hapus Percakapan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Area Chat --}}
        <div class="col-lg-9">
            <div class="chat-container">
                <div class="chat-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-robot fs-4"></i>
                        <div>
                            <div class="fw-bold">EduBot AI</div>
                            <div class="small opacity-75" style="font-size:.7rem;">Asisten Belajar Cerdas</div>
                        </div>
                    </div>
                    <span class="badge bg-success-subtle text-success-emphasis">Online</span>
                </div>

                <div class="chat-box" id="chat-box">
                    {{-- Sapaan Awal --}}
                    <div class="chat-bubble chat-ai">
                        Halo <strong>{{ auth()->user()->name }}</strong>! 👋<br>
                        Saya EduBot, asisten belajar Anda. Ada materi atau soal yang ingin ditanyakan hari ini?
                        
                        {{-- Suggestion Chips --}}
                        <div class="suggestion-chips" id="suggestion-chips">
                            <button type="button" class="suggestion-chip" onclick="useSuggestion(this)">Jelaskan materi ini secara singkat</button>
                            <button type="button" class="suggestion-chip" onclick="useSuggestion(this)">Buatkan 3 contoh soal</button>
                            <button type="button" class="suggestion-chip" onclick="useSuggestion(this)">Apa itu variabel dalam pemrograman?</button>
                        </div>
                    </div>

                    {{-- Render History --}}
                    @foreach ($messages as $msg)
                        <div class="chat-bubble chat-{{ $msg->role === 'user' ? 'user' : 'ai' }}">
                            @if ($msg->role === 'assistant')
                                {!! Str::markdown($msg->content) !!}
                            @else
                                {!! nl2br(e($msg->content)) !!}
                            @endif
                        </div>
                    @endforeach

                    {{-- Typing Indicator --}}
                    <div class="typing-indicator" id="typing">
                        <span></span><span></span><span></span>
                    </div>
                </div>

                <div class="chat-input-area">
                    {{-- Tampilan Dropdown Mapel untuk Mobile --}}
                    <div class="d-lg-none mb-2">
                        <select id="context-subject-mobile" class="form-select form-select-sm subject-selector">
                            <option value="">— Umum (Semua Mapel) —</option>
                            @foreach ($subjects as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <form id="chat-form" action="{{ route('siswa.ai.send') }}" method="POST" class="d-flex gap-2 align-items-end">
                        @csrf
                        <textarea id="message-input" name="message" class="form-control chat-textarea" rows="1" placeholder="Tanya sesuatu tentang pelajaran..." required></textarea>
                        <button type="submit" class="btn btn-edu-primary" id="send-btn" style="height: 42px; width: 42px; border-radius: 50%; padding: 0;">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<!-- Marked.js untuk Markdown -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<!-- Highlight.js untuk Kode -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>

<script>
    // Fungsi untuk klik Suggestion Chip
    function useSuggestion(el) {
        const input = document.getElementById('message-input');
        input.value = el.innerText;
        document.getElementById('chat-form').requestSubmit();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('chat-form');
        const input = document.getElementById('message-input');
        const chatBox = document.getElementById('chat-box');
        const typing = document.getElementById('typing');
        const sendBtn = document.getElementById('send-btn');
        const csrfToken = document.querySelector('input[name="_token"]').value;
        
        // Sinkronisasi 2 dropdown mapel (Desktop & Mobile)
        const subjectSelectors = document.querySelectorAll('.subject-selector');

        // Auto-resize textarea
        input.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Scroll ke bawah saat halaman dimuat
        chatBox.scrollTop = chatBox.scrollHeight;

        // Fungsi untuk menambahkan tombol Copy pada blok kode
        function addCopyButtons() {
            document.querySelectorAll('.chat-ai pre').forEach(pre => {
                if(!pre.querySelector('.copy-code-btn')) {
                    const btn = document.createElement('button');
                    btn.className = 'copy-code-btn';
                    btn.innerText = 'Copy';
                    btn.onclick = () => {
                        const code = pre.querySelector('code').innerText;
                        navigator.clipboard.writeText(code);
                        btn.innerText = 'Copied!';
                        setTimeout(() => btn.innerText = 'Copy', 2000);
                    };
                    pre.appendChild(btn);
                }
            });
        }
        
        // Terapkan tombol copy pada history chat yang sudah ada
        addCopyButtons();
        document.querySelectorAll('.chat-ai pre code').forEach((el) => hljs.highlightElement(el));

        // Fitur Kirim via Enter (Shift+Enter untuk baris baru)
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                form.dispatchEvent(new Event('submit'));
            }
        });

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const message = input.value.trim();
            if (!message) return;

            // Sembunyikan chips saran jika ada
            const chips = document.getElementById('suggestion-chips');
            if(chips) chips.style.display = 'none';

            // Tampilkan pesan user
            const userBubble = document.createElement('div');
            userBubble.className = 'chat-bubble chat-user';
            userBubble.innerHTML = message.replace(/\n/g, '<br>');
            chatBox.insertBefore(userBubble, typing);
            
            // Reset input
            input.value = '';
            input.style.height = 'auto';
            input.disabled = true;
            sendBtn.disabled = true;
            typing.style.display = 'flex';
            chatBox.scrollTop = chatBox.scrollHeight;

            // Ambil value subject_id (prioritaskan yang terlihat)
            let subjectId = null;
            const mobileSelect = document.getElementById('context-subject-mobile');
            const desktopSelect = document.getElementById('context-subject-desktop');
            if (window.innerWidth < 992) {
                subjectId = mobileSelect.value || null;
            } else {
                subjectId = desktopSelect.value || null;
            }

            try {
                const response = await fetch('{{ route("siswa.ai.send") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        message: message,
                        subject_id: subjectId
                    })
                });

                const data = await response.json().catch(() => ({ error: 'Terjadi kesalahan pada server. Cek log Laravel.' }));

                if (!response.ok) throw new Error(data.error || 'Gagal menghubungi server.');

                // Tampilkan balasan AI
                const aiBubble = document.createElement('div');
                aiBubble.className = 'chat-bubble chat-ai';
                
                // Render Markdown
                aiBubble.innerHTML = marked.parse(data.reply);
                
                // Highlight Code di dalam bubble baru
                aiBubble.querySelectorAll('pre code').forEach((el) => hljs.highlightElement(el));
                
                chatBox.insertBefore(aiBubble, typing);
                
                // Tambahkan tombol copy setelah render
                addCopyButtons();

            } catch (error) {
                const errorBubble = document.createElement('div');
                errorBubble.className = 'chat-bubble chat-ai text-danger border-danger';
                errorBubble.innerHTML = `<i class="bi bi-exclamation-triangle-fill me-2"></i> ${error.message}`;
                chatBox.insertBefore(errorBubble, typing);
                console.error("Detail Error:", error);
            } finally {
                input.disabled = false;
                sendBtn.disabled = false;
                typing.style.display = 'none';
                input.focus();
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        });
    });
</script>
@endpush