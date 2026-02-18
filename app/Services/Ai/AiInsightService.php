<?php

namespace App\Services\Ai;

use App\Models\Visitor;
use App\Models\VisitorAiInsight;
use App\Services\Ai\Contracts\AiProviderInterface;
use Illuminate\Support\Facades\App;

class AiInsightService
{
    public function __construct(
        protected PayloadBuilder $payloadBuilder,
        protected ?AiProviderInterface $provider = null
    ) {
        $this->provider = $this->provider ?? $this->resolveProvider();
    }

    /**
     * Generate and store AI insights for a visitor. Does not modify tracer data.
     */
    public function generateAndStore(Visitor $visitor): VisitorAiInsight
    {
        $payload = $this->payloadBuilder->build($visitor);
        $insights = $this->provider->generateInsights($payload);

        return VisitorAiInsight::updateOrCreate(
            ['visitor_id' => $visitor->id],
            [
                'site_id' => $visitor->site_id,
                'activity_summary' => $insights['activity_summary'],
                'behavior_insights' => $insights['behavior_insights'],
                'risk_detection' => $insights['risk_detection'],
                'engagement_score' => $insights['engagement_score'],
                'profile_analysis' => $insights['profile_analysis'],
                'recommendations' => $insights['recommendations'],
                'metadata' => $insights['metadata'],
                'last_calculated_at' => now(),
            ]
        );
    }

    /**
     * Build payload only (for external use or testing). Read-only from tracer.
     *
     * @return array<string, mixed>
     */
    public function buildPayload(Visitor $visitor): array
    {
        return $this->payloadBuilder->build($visitor);
    }

    protected function resolveProvider(): AiProviderInterface
    {
        $provider = config('ai.provider', 'rule_based');

        if ($provider === 'openai' && config('ai.openai.api_key')) {
            return new OpenAiProvider(
                config('ai.openai.api_key'),
                config('ai.openai.model', 'gpt-4o-mini')
            );
        }

        return App::make(RuleBasedAiProvider::class);
    }
}
