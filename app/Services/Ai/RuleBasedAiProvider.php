<?php

namespace App\Services\Ai;

use App\Services\Ai\Contracts\AiProviderInterface;

class RuleBasedAiProvider implements AiProviderInterface
{
    public function generateInsights(array $payload): array
    {
        $engagementScore = $this->computeEngagementScore($payload);
        $riskDetection = $this->detectRisks($payload);
        $behaviorInsights = $this->buildBehaviorInsights($payload);
        $profileAnalysis = $this->buildProfileAnalysis($payload);
        $recommendations = $this->buildRecommendations($payload, $engagementScore, $riskDetection);
        $activitySummary = $this->buildActivitySummary($payload, $behaviorInsights, $riskDetection);

        return [
            'activity_summary' => $activitySummary,
            'behavior_insights' => $behaviorInsights,
            'risk_detection' => $riskDetection,
            'engagement_score' => $engagementScore,
            'profile_analysis' => $profileAnalysis,
            'recommendations' => $recommendations,
            'metadata' => [
                'provider' => 'rule_based',
                'calculated_at' => now()->toIso8601String(),
            ],
        ];
    }

    private function computeEngagementScore(array $payload): float
    {
        $score = 0.0;
        $totalEvents = (int) ($payload['total_events'] ?? 0);
        $sessionMinutes = (float) ($payload['session_duration_minutes'] ?? 0);
        $pagesViewed = count($payload['pages_viewed'] ?? []);
        $hasLeadInfo = (bool) ($payload['has_lead_info'] ?? false);
        $reportsCount = count($payload['reports_or_submissions'] ?? []);
        $clicksCount = count($payload['clicks'] ?? []);
        $searchesCount = count($payload['searches'] ?? []);

        if ($totalEvents >= 1) {
            $score += min(25, $totalEvents * 2);
        }
        if ($sessionMinutes >= 1) {
            $score += min(25, $sessionMinutes * 2);
        }
        if ($pagesViewed >= 1) {
            $score += min(20, $pagesViewed * 4);
        }
        if ($hasLeadInfo) {
            $score += 15;
        }
        if ($reportsCount > 0) {
            $score += min(10, $reportsCount * 5);
        }
        if ($clicksCount > 0 || $searchesCount > 0) {
            $score += min(5, ($clicksCount + $searchesCount) * 2);
        }

        return min(100, round($score, 2));
    }

    private function detectRisks(array $payload): array
    {
        $risks = [];
        $actionsPerMinute = (float) ($payload['action_frequency']['actions_per_minute'] ?? 0);
        $totalEvents = (int) ($payload['total_events'] ?? 0);
        $sessionMinutes = (float) ($payload['session_duration_minutes'] ?? 0);

        if ($sessionMinutes > 0 && $totalEvents > 50 && $actionsPerMinute > 30) {
            $risks[] = [
                'level' => 'medium',
                'label' => 'High action frequency',
                'description' => 'Unusually high number of actions per minute; may indicate automated behavior.',
            ];
        }

        if ($totalEvents === 0) {
            $risks[] = [
                'level' => 'low',
                'label' => 'No tracked activity',
                'description' => 'No events recorded for this visitor yet.',
            ];
        }

        if (empty($risks)) {
            $risks[] = [
                'level' => 'none',
                'label' => 'No significant risk',
                'description' => 'Behavior appears normal within tracked metrics.',
            ];
        }

        return $risks;
    }

    private function buildBehaviorInsights(array $payload): array
    {
        $insights = [];
        $eventBreakdown = $payload['event_type_breakdown'] ?? [];
        $flow = $payload['navigation_flow'] ?? [];
        $sessionMinutes = (float) ($payload['session_duration_minutes'] ?? 0);

        if (count($flow) > 0) {
            $insights[] = 'Viewed ' . count($flow) . ' page(s); journey starts at ' . ($flow[0]['title'] ?: $flow[0]['url'] ?? 'N/A');
        }
        if ($sessionMinutes > 5) {
            $insights[] = 'Session duration suggests sustained engagement (' . round($sessionMinutes, 1) . ' minutes).';
        }
        if (! empty($payload['searches'])) {
            $insights[] = 'Performed ' . count($payload['searches']) . ' search(es): ' . implode(', ', array_slice($payload['searches'], 0, 3));
        }
        if (! empty($payload['clicks'])) {
            $insights[] = 'Clicked/interacted with ' . count($payload['clicks']) . ' element(s).';
        }
        if (! empty($payload['reports_or_submissions'])) {
            $insights[] = 'Submitted ' . count($payload['reports_or_submissions']) . ' form(s).';
        }
        if (empty($insights)) {
            $insights[] = 'Limited activity so far; more data will improve insights.';
        }

        return $insights;
    }

    private function buildProfileAnalysis(array $payload): array
    {
        $profile = [];
        $profile['source'] = $payload['source'] ?? 'Direct';
        $profile['total_events'] = (int) ($payload['total_events'] ?? 0);
        $profile['session_duration_minutes'] = round((float) ($payload['session_duration_minutes'] ?? 0), 2);
        $profile['pages_viewed'] = count($payload['pages_viewed'] ?? []);
        $profile['has_lead_info'] = (bool) ($payload['has_lead_info'] ?? false);
        $profile['first_seen'] = $payload['first_seen_at'] ?? null;
        $profile['last_seen'] = $payload['last_seen_at'] ?? null;

        return $profile;
    }

    private function buildRecommendations(array $payload, float $engagementScore, array $riskDetection): array
    {
        $recommendations = [];

        if ($engagementScore >= 70) {
            $recommendations[] = 'High engagement: consider follow-up or personalized offer.';
        } elseif ($engagementScore >= 40) {
            $recommendations[] = 'Moderate engagement: nurture with relevant content or email.';
        } elseif ($engagementScore < 20 && ($payload['total_events'] ?? 0) > 0) {
            $recommendations[] = 'Low engagement: try different messaging or clearer CTAs.';
        }

        if (($payload['has_lead_info'] ?? false) && count($payload['reports_or_submissions'] ?? []) === 0) {
            $recommendations[] = 'Lead info present but no form submission event; verify tracking on forms.';
        }

        $hasRisk = collect($riskDetection)->contains('level', 'medium');
        if ($hasRisk) {
            $recommendations[] = 'Review risk flags before automated actions.';
        }

        if (empty($recommendations)) {
            $recommendations[] = 'Continue monitoring; gather more activity for better recommendations.';
        }

        return $recommendations;
    }

    private function buildActivitySummary(array $payload, array $behaviorInsights, array $riskDetection): string
    {
        $parts = [];
        $parts[] = 'Visitor from ' . ($payload['source'] ?? 'Direct') . '.';
        $parts[] = 'Total actions: ' . ($payload['total_events'] ?? 0) . ' over ' . round((float) ($payload['session_duration_minutes'] ?? 0), 1) . ' minutes.';
        $parts[] = implode(' ', array_slice($behaviorInsights, 0, 2));
        $highRisk = collect($riskDetection)->firstWhere('level', 'medium');
        if ($highRisk) {
            $parts[] = 'Note: ' . $highRisk['label'];
        }

        return implode(' ', $parts);
    }
}
