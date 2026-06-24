<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AnthropicService
{
    protected string $apiKey;
    protected string $model = 'claude-sonnet-4-6';

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.key');
    }

    public function chat(string $systemPrompt, array $messages): string
    {
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model' => $this->model,
            'max_tokens' => 1024,
            'system' => $systemPrompt,
            'messages' => $messages,
        ]);

        return $response->json('content.0.text', 'Erro ao processar resposta.');
    }
}
