<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\AiChatRequest;
use App\Models\AiMessage;
use App\Models\Subject;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Exception;

class AiChatController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();
        
        // Ambil session aktif atau buat baru
        $sessionId = $request->session()->get('ai_session_id');
        if (!$sessionId) {
            $sessionId = (string) Str::uuid();
            $request->session()->put('ai_session_id', $sessionId);
        }

        $messages = AiMessage::where('user_id', $student->id)
            ->where('session_id', $sessionId)
            ->orderBy('created_at')
            ->get();

        $subjects = Subject::orderBy('name')->get(['id', 'name']);

        return view('student.ai.chat', compact('messages', 'subjects', 'sessionId'));
    }

    public function send(AiChatRequest $request, \App\Services\GeminiService $ai): JsonResponse
    {
        $student = $request->user();
        
        // 1. Terapkan Rate Limiting (Maks 10 request per menit)
        $rateKey = 'ai_chat:' . $student->id;
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return response()->json([
                'error' => "Terlalu banyak permintaan. Harap tunggu {$seconds} detik lagi."
            ], 429);
        }
        RateLimiter::hit($rateKey, 60);

        $messageText = $request->input('message');
        $subjectId = $request->input('subject_id');
        $sessionId = $request->session()->get('ai_session_id') ?? (string) Str::uuid();

        // 2. Simpan pesan user ke DB
        AiMessage::create([
            'user_id' => $student->id,
            'session_id' => $sessionId,
            'role' => 'user',
            'content' => $messageText,
            'subject_id' => $subjectId,
        ]);

        // 3. Ambil history (maksimal 10 pesan terakhir untuk menghemat token)
        $history = AiMessage::where('user_id', $student->id)
            ->where('session_id', $sessionId)
            ->whereIn('role', ['user', 'assistant'])
            ->orderByDesc('created_at')
            ->take(10)
            ->get()
            ->reverse()
            ->values()
            ->map(function ($msg) {
                return [
                    'role' => $msg->role === 'assistant'
                        ? 'model'
                        : 'user',

                    'parts' => [
                        [
                            'text' => $msg->content
                        ]
                    ]
                ];
            })
            ->values()
            ->all();

        // Hapus pesan user terbaru dari history agar tidak dobel (karena kita kirim sbg $newMessage)
        array_pop($history);

        // 4. Ambil nama mapel untuk konteks
        $context = null;
        if ($subjectId) {
            $context = Subject::find($subjectId)?->name;
        }

        // 5. Tembak ke Gemini API
        try {
            $reply = $ai->generateResponse($history, $messageText, $context);

            // 6. Simpan balasan AI ke DB
            $aiMsg = AiMessage::create([
                'user_id' => $student->id,
                'session_id' => $sessionId,
                'role' => 'assistant',
                'content' => $reply,
                'subject_id' => $subjectId,
            ]);

            return response()->json([
                'ok' => true,
                'reply' => $reply,
                'created_at' => $aiMsg->created_at->format('H:i'),
            ]);

        } catch (Exception $e) {
            // Jika AI gagal, hapus pesan user dari DB agar tidak menggantung tanpa balasan
            AiMessage::where('user_id', $student->id)
                ->where('session_id', $sessionId)
                ->where('role', 'user')
                ->latest()
                ->first()
                ?->delete();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function clear(Request $request)
    {
        $student = $request->user();
        $sessionId = $request->session()->get('ai_session_id');

        if ($sessionId) {
            AiMessage::where('user_id', $student->id)
                ->where('session_id', $sessionId)
                ->delete();
        }

        // Buat session baru
        $request->session()->put('ai_session_id', (string) Str::uuid());

        return redirect()->route('siswa.ai.chat')->with('success', 'Percakapan berhasil dihapus.');
    }
}