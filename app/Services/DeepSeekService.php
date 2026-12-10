<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class DeepSeekService
{
    protected string $apiKey;
    protected string $baseUrl;
    protected string $model;

    public function __construct()
    {
        $this->apiKey = config('services.deepseek.api_key');
        // Pastikan base URL berakhiran /v1
        $this->baseUrl = rtrim(config('services.deepseek.base_url', 'https://api.deepseek.com/v1'), '/');
        $this->model = config('services.deepseek.model', 'deepseek-chat');
    }

    public function generateResponse(array $history, string $newMessage, ?string $context = null): string
    {
        if (empty($this->apiKey)) {
            throw new Exception('API Key DeepSeek belum dikonfigurasi di .env');
        }

        $systemPrompt = "Anda adalah EduBot AI, asisten belajar cerdas untuk siswa SMK di Indonesia. "
            . "Tugas Anda adalah menjelaskan materi pelajaran dengan bahasa Indonesia yang sederhana, ramah, dan mudah dipahami. "
            . "Berikan contoh jika diperlukan. Jangan pernah memberikan jawaban langsung untuk soal ujian/quiz, "
            . "tetapi bimbing siswa untuk menemukan jawabannya sendiri. "
            . "Gunakan format markdown (bold, bullet points, code blocks) untuk merapikan teks.";

        if ($context) {
            $systemPrompt .= "\nKonteks saat ini: Siswa sedang belajar tentang mata pelajaran {$context}.";
        }

        $messages = [['role' => 'system', 'content' => $systemPrompt]];

        // Masukkan history chat
        foreach ($history as $msg) {
            $messages[] = [
                'role' => $msg['role'] === 'model' ? 'assistant' : $msg['role'],
                'content' => $msg['parts'][0]['text'] ?? ''
            ];
        }

        // Pesan baru dari user
        $messages[] = ['role' => 'user', 'content' => $newMessage];

        try {
            // Sesuai artikel, gunakan HTTP Client dengan Bearer Token
            $response = Http::withToken($this->apiKey)
                ->timeout(60)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post("{$this->baseUrl}/chat/completions", [
                    'model' => $this->model,
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 1024,
                ]);

            if ($response->failed()) {
                // Log detail error dari DeepSeek untuk debugging
                Log::error('DeepSeek API Error: ' . $response->body());
                throw new Exception('Gagal menghubungi server AI. Silakan coba beberapa saat lagi.');
            }

            $data = $response->json();
            
            if (!isset($data['choices'][0]['message']['content'])) {
                throw new Exception('AI tidak mengembalikan jawaban yang valid.');
            }

            return $data['choices'][0]['message']['content'];

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('DeepSeek Timeout: ' . $e->getMessage());
            throw new Exception('Koneksi ke AI terputus. Periksa koneksi internet Anda.');
        } catch (Exception $e) {
            throw $e;
        }
    }
}