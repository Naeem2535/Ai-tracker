<?php

namespace App\Services\Ai;

use App\Models\Visitor;

class PayloadBuilder
{
    /**
     * Build a structured payload from visitor and events for AI analysis.
     * Does not modify any tracer data; read-only.
     *
     * @return array<string, mixed>
     */
    public function build(Visitor $visitor): array
    {
        $events = $visitor->trackingEvents()->orderBy('created_at')->get();

        $sessionDuration = $this->computeSessionDuration($visitor);
        $actionFrequency = $this->computeActionFrequency($events);
        $navigationFlow = $this->buildNavigationFlow($events);
        $eventTypeCounts = $this->eventTypeCounts($events);
        $reportsOrSubmissions = $this->extractReportsOrSubmissions($events);

        return [
            'visitor_uuid' => $visitor->visitor_uuid,
            'site_id' => $visitor->site_id,
            'first_seen_at' => $visitor->first_seen_at?->toIso8601String(),
            'last_seen_at' => $visitor->last_seen_at?->toIso8601String(),
            'session_duration_minutes' => round($sessionDuration / 60, 2),
            'total_events' => $events->count(),
            'action_frequency' => $actionFrequency,
            'event_type_breakdown' => $eventTypeCounts,
            'navigation_flow' => $navigationFlow,
            'reports_or_submissions' => $reportsOrSubmissions,
            'pages_viewed' => $events->where('event_type', 'page_view')->map(fn ($e) => [
                'url' => $e->page_url,
                'title' => $e->page_title,
                'time_spent_seconds' => $e->time_spent_seconds,
                'at' => $e->created_at?->toIso8601String(),
            ])->values()->all(),
            'clicks' => $events->where('event_type', 'click')->pluck('event_value')->filter()->values()->all(),
            'searches' => $events->where('event_type', 'search')->pluck('event_value')->filter()->values()->all(),
            'source' => $visitor->source_label ?? 'Direct',
            'has_lead_info' => ! empty(trim($visitor->lead_name ?? '') . trim($visitor->lead_email ?? '') . trim($visitor->lead_phone ?? '')),
        ];
    }

    private function computeSessionDuration(Visitor $visitor): float
    {
        if (! $visitor->first_seen_at || ! $visitor->last_seen_at) {
            return 0;
        }
        return $visitor->first_seen_at->diffInSeconds($visitor->last_seen_at);
    }

    private function computeActionFrequency(\Illuminate\Support\Collection $events): array
    {
        $total = $events->count();
        $first = $events->first();
        $last = $events->last();
        $spanSeconds = $first && $last ? $first->created_at->diffInSeconds($last->created_at) : 0;

        return [
            'total_actions' => $total,
            'timespan_seconds' => $spanSeconds,
            'actions_per_minute' => $spanSeconds > 0 ? round(($total / $spanSeconds) * 60, 2) : 0,
        ];
    }

    private function buildNavigationFlow(\Illuminate\Support\Collection $events): array
    {
        $pageViews = $events->where('event_type', 'page_view');
        $flow = [];
        foreach ($pageViews as $e) {
            $flow[] = [
                'url' => $e->page_url,
                'title' => $e->page_title,
                'at' => $e->created_at?->toIso8601String(),
            ];
        }
        return $flow;
    }

    private function eventTypeCounts(\Illuminate\Support\Collection $events): array
    {
        $counts = $events->groupBy('event_type')->map->count();
        return $counts->all();
    }

    private function extractReportsOrSubmissions(\Illuminate\Support\Collection $events): array
    {
        $formSubmits = $events->where('event_type', 'form_submit');
        return $formSubmits->map(fn ($e) => [
            'at' => $e->created_at?->toIso8601String(),
            'value' => $e->event_value,
        ])->values()->all();
    }
}
