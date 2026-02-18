<?php

namespace App\Services\Ai;

use App\Services\Ai\Contracts\AiProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAiProvider implements AiProviderInterface
{
    public function __construct(
        protected string $apiKey,
        protected string $model = 'gpt-4o-mini'
    ) {}

    public function generateInsights(array $payload): array
    {
        $fallback = (new RuleBasedAiProvider)->generateInsights($payload);

        $prompt = $this->buildPrompt($payload);

        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(30)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an analyst that outputs JSON only. For user activity data, return a single JSON object with exactly these keys: activity_summary (string, 1-3 sentences), behavior_insights (array of strings), risk_detection (array of objects with keys: level, label, description), engagement_score (number 0-100), profile_analysis (object with keys: source, total_events, session_duration_minutes, pages_viewed, has_lead_info, first_seen, last_seen, and optional notes string), recommendations (array of strings), metadata (object with provider: "openai", calculated_at: ISO date). No markdown, no code block wrapper.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'response_format' => ['type' => 'json_object'],
                    'temperature' => 0.3,
                ]);

            if (! $response->successful()) {
                Log::warning('AI OpenAI API error', ['status' => $response->status(), 'body' => $response->body()]);
                return $fallback;
            }

            $body = $response->json();
            $content = $body['choices'][0]['message']['content'] ?? null;
            if (! $content) {
                return $fallback;
            }

            $decoded = json_decode($content, true);
            if (! is_array($decoded)) {
                return $fallback;
            }

            return [
                'activity_summary' => $decoded['activity_summary'] ?? $fallback['activity_summary'],
                'behavior_insights' => $decoded['behavior_insights'] ?? $fallback['behavior_insights'],
                'risk_detection' => $decoded['risk_detection'] ?? $fallback['risk_detection'],
                'engagement_score' => (float) ($decoded['engagement_score'] ?? $fallback['engagement_score']),
                'profile_analysis' => $decoded['profile_analysis'] ?? $fallback['profile_analysis'],
                'recommendations' => $decoded['recommendations'] ?? $fallback['recommendations'],
                'metadata' => array_merge($decoded['metadata'] ?? [], [
                    'provider' => 'openai',
                    'calculated_at' => now()->toIso8601String(),
                ]),
            ];
        } catch (\Throwable $e) {
            Log::warning('AI OpenAI exception', ['message' => $e->getMessage()]);
            return $fallback;
        }
    }

    private function buildPrompt(array $payload): string
    {
        $safe = json_encode($payload, JSON_UNESCAPED_SLASHES);
        return "Analyze this visitor activity payload and return the JSON object as specified in the system message.\n\nPayload:\n" . $safe;
    }
}
