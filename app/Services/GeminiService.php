<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;
use Exception;

class GeminiService
{
    protected string $apiKey;
    protected string $baseUrl;
    protected string $model;

    public function __construct()
    {
        $this->apiKey = trim(
            (string) config('services.gemini.api_key', '')
        );

        $this->baseUrl = rtrim(
            config(
                'services.gemini.base_url',
                'https://generativelanguage.googleapis.com/v1beta'
            ),
            '/'
        );

        $this->model = config(
            'services.gemini.model',
            'gemini-3.8-flash'
        );
    }

    public function generateResponse(
        array $history,
        string $newMessage,
        ?string $context = null
    ): string {

        if (empty($this->apiKey)) {
            throw new Exception(
                'Gemini API Key belum dikonfigurasi.'
            );
        }

        $systemPrompt =
            "Anda adalah EduBot AI, asisten belajar cerdas untuk siswa SMK di Indonesia. "
            . "Jelaskan materi menggunakan bahasa Indonesia yang sederhana, ramah, dan mudah dipahami. "
            . "Berikan contoh jika diperlukan. "
            . "Jangan memberikan jawaban langsung untuk soal ujian atau quiz, "
            . "tetapi bimbing siswa menemukan jawabannya sendiri. "
            . "Gunakan format Markdown agar jawaban mudah dibaca.";

        if ($context) {
            $systemPrompt .=
                "\nKonteks mata pelajaran siswa: {$context}.";
        }

        // Pastikan history berupa array dengan indeks berurutan.
        $history = array_values(array_filter(
            $history,
            function ($item) {
                return is_array($item)
                    && isset($item['role'], $item['parts'])
                    && in_array(
                        $item['role'],
                        ['user', 'model'],
                        true
                    );
            }
        ));

        // Gabungkan history dan pesan terbaru.
        $contents = array_merge(
            $history,
            [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $newMessage]
                    ]
                ]
            ]
        );

        $payload = [
            'systemInstruction' => [
                'parts' => [
                    ['text' => $systemPrompt]
                ]
            ],

            'contents' => $contents,

            'generationConfig' => [
                'temperature' => (float) config(
                    'services.gemini.temperature',
                    0.7
                ),

                'maxOutputTokens' => (int) config(
                    'services.gemini.max_output_tokens',
                    2048
                ),
            ],
        ];

        $url = "{$this->baseUrl}/models/{$this->model}:generateContent";

        try {

            // Maksimal 3 kali percobaan.
            for ($attempt = 1; $attempt <= 3; $attempt++) {

                $response = Http::connectTimeout(15)
                    ->timeout((int) config(
                        'services.gemini.timeout',
                        90
                    ))
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => $this->apiKey,
                    ])
                    ->post($url, $payload);

                // Coba ulang jika server sedang sibuk.
                if (
                    in_array($response->status(), [429, 503], true)
                    && $attempt < 3
                ) {
                    Log::warning('Gemini sedang sibuk.', [
                        'status' => $response->status(),
                        'attempt' => $attempt,
                    ]);

                    sleep($attempt);
                    continue;
                }

                if ($response->failed()) {

                    Log::error('Gemini API Error', [
                        'status' => $response->status(),
                        'response' => $response->json(),
                    ]);

                    if ($response->status() === 429) {
                        throw new Exception(
                            'Batas penggunaan AI tercapai. Silakan coba beberapa saat lagi.'
                        );
                    }

                    if ($response->status() === 503) {
                        throw new Exception(
                            'Server AI sedang sibuk. Silakan coba kembali beberapa saat lagi.'
                        );
                    }

                    if ($response->status() === 400) {
                        throw new Exception(
                            'Format permintaan AI tidak valid. Periksa konfigurasi percakapan.'
                        );
                    }

                    if (
                        in_array($response->status(), [401, 403], true)
                    ) {
                        throw new Exception(
                            'API Key Gemini tidak valid atau tidak memiliki akses.'
                        );
                    }

                    throw new Exception(
                        'Gemini API mengalami kesalahan. Silakan coba kembali.'
                    );
                }

                $data = $response->json();

                $answer = data_get(
                    $data,
                    'candidates.0.content.parts.0.text'
                );

                if (!is_string($answer) || trim($answer) === '') {
                    Log::warning('Gemini response tidak berisi teks.', [
                        'response' => $data,
                    ]);

                    throw new Exception(
                        'AI tidak menghasilkan jawaban. Silakan coba lagi.'
                    );
                }

                return $answer;
            }

            throw new Exception(
                'Server AI belum dapat dihubungi. Silakan coba lagi.'
            );

        } catch (ConnectionException $e) {

            Log::error('Gemini Connection Error', [
                'message' => $e->getMessage(),
            ]);

            throw new Exception(
                'Koneksi ke server AI terputus. Periksa internet dan coba lagi.'
            );

        } catch (Exception $e) {

            throw $e;
        }
    }
}