<?php

namespace App\Services\Ai\Contracts;

interface AiProviderInterface
{
    /**
     * Generate AI insights from structured visitor analysis payload.
     *
     * @param array<string, mixed> $payload
     * @return array{activity_summary: string|null, behavior_insights: array, risk_detection: array, engagement_score: float, profile_analysis: array, recommendations: array, metadata: array}
     */
    public function generateInsights(array $payload): array;
}
