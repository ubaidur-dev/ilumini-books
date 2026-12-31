<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqClient
{
    private const ENDPOINT = 'https://api.groq.com/openai/v1/chat/completions';
    private const DEFAULT_MODEL = 'openai/gpt-oss-120b';

    
    
    private const MAX_RETRY_WAIT = 25;

    



    public function chat(
        string $systemPrompt,
        string $userPrompt,
        float $temperature = 0.1,
        int $maxTokens = 3000
    ): ?array {
        $apiKey = config('services.groq.key');

        if (empty($apiKey)) {
            Log::warning('GroqClient: GROQ_API_KEY is not configured');
            return null;
        }

        $model = config('services.groq.model', self::DEFAULT_MODEL);

        $payload = [
            'model' => $model,
            'temperature' => $temperature,
            'max_tokens' => $maxTokens,
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
        ];

        
        
        if (str_contains($model, 'gpt-oss') || str_contains($model, 'qwen')) {
            $payload['reasoning_effort'] = 'low';
        }

        for ($attempt = 1; $attempt <= 2; $attempt++) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])
                    ->timeout(60)
                    ->post(self::ENDPOINT, $payload);

                if ($response->status() === 429 && $attempt === 1) {
                    $wait = $this->retryAfterSeconds($response);
                    if ($wait > 0 && $wait <= self::MAX_RETRY_WAIT) {
                        Log::warning('GroqClient: rate limited, retrying', ['wait' => $wait]);
                        sleep($wait);
                        continue;
                    }
                }

                if ($response->failed()) {
                    Log::error('GroqClient: request failed', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                    return null;
                }

                $parsed = json_decode($response->json('choices.0.message.content'), true);

                return \is_array($parsed) ? $parsed : null;

            } catch (\Exception $e) {
                Log::error('GroqClient: exception', ['message' => $e->getMessage()]);
                return null;
            }
        }

        return null;
    }

    private function retryAfterSeconds($response): int
    {
        $header = $response->header('retry-after');
        if (is_numeric($header)) {
            return (int) ceil((float) $header) + 1;
        }

        
        if (preg_match('/try again in ([\d.]+)s/i', $response->body(), $m)) {
            return (int) ceil((float) $m[1]) + 1;
        }

        return 0;
    }
}
