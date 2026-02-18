@extends('layouts.app')

@section('title', 'AI Insight – ' . Str::limit($visitor->visitor_uuid, 12))

@section('content')
<div class="lead-detail-wrap ai-insight-detail-wrap">
    <div class="lead-detail-inner">
        <header class="dashboard-header lead-detail-header">
            <a href="{{ route('leads.ai-insights.index', ['site_id' => $site->id]) }}" class="back-link">← AI Insights</a>
            <a href="{{ route('leads.show', [$site, $visitor->visitor_uuid]) }}" class="back-link">View lead</a>
            <h1>AI Insight: <code>{{ $visitor->visitor_uuid }}</code></h1>
            @if($visitor->lead_name)
                <p class="lead-meta">{{ $visitor->lead_name }} · {{ $visitor->lead_email ?? '—' }}</p>
            @endif
        </header>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($insight)
            <div class="ai-detail-actions">
                <form action="{{ route('leads.ai-insights.refresh-one', [$site, $visitor->visitor_uuid]) }}" method="post">
                    @csrf
                    <button type="submit" class="btn-primary">Refresh insight</button>
                </form>
            </div>

            <section class="card ai-card">
                <h2 class="card-title">Activity summary</h2>
                <p class="ai-summary-text">{{ $insight->activity_summary }}</p>
                <p class="ai-meta">Last calculated: {{ $insight->last_calculated_at?->format('M d, Y H:i') }} · Provider: {{ $insight->metadata['provider'] ?? '—' }}</p>
            </section>

            <section class="card ai-card">
                <h2 class="card-title">Engagement score</h2>
                <div class="engagement-score-wrap">
                    <span class="engagement-score-value engagement-{{ $insight->engagement_score >= 70 ? 'high' : ($insight->engagement_score >= 40 ? 'medium' : 'low') }}">{{ number_format($insight->engagement_score, 0) }}</span>
                    <span class="engagement-score-label">/ 100</span>
                </div>
            </section>

            <section class="card ai-card">
                <h2 class="card-title">Behavior insights</h2>
                <ul class="ai-list">
                    @foreach($insight->behavior_insights ?? [] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </section>

            <section class="card ai-card">
                <h2 class="card-title">Risk detection</h2>
                <ul class="ai-risk-list">
                    @foreach($insight->risk_detection ?? [] as $risk)
                        <li class="ai-risk ai-risk-{{ $risk['level'] ?? 'none' }}">
                            <strong>{{ $risk['label'] ?? '—' }}</strong>
                            <span>{{ $risk['description'] ?? '' }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="card ai-card">
                <h2 class="card-title">Profile analysis</h2>
                <dl class="ai-dl">
                    @foreach($insight->profile_analysis ?? [] as $key => $value)
                        <dt>{{ str_replace('_', ' ', ucfirst($key)) }}</dt>
                        <dd>{{ is_bool($value) ? ($value ? 'Yes' : 'No') : $value }}</dd>
                    @endforeach
                </dl>
            </section>

            <section class="card ai-card">
                <h2 class="card-title">Recommendations</h2>
                <ul class="ai-list">
                    @foreach($insight->recommendations ?? [] as $rec)
                        <li>{{ $rec }}</li>
                    @endforeach
                </ul>
            </section>
        @else
            <section class="card ai-card">
                <p class="ai-no-insight">No AI insight for this visitor yet.</p>
                <form action="{{ route('leads.ai-insights.refresh-one', [$site, $visitor->visitor_uuid]) }}" method="post">
                    @csrf
                    <button type="submit" class="btn-primary">Generate insight</button>
                </form>
            </section>
        @endif
    </div>
</div>
@endsection
