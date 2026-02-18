{{-- Include in lead-detail: AI insight card for this visitor. Uses external CSS .ai-dashboard.css --}}
@php
    $insight = $visitor->aiInsight;
@endphp
<section class="card ai-card ai-insight-card-embed">
    <h2 class="card-title">AI insights</h2>
    @if($insight)
        <p class="ai-summary-text">{{ Str::limit($insight->activity_summary, 200) }}</p>
        <div class="ai-embed-meta">
            <span class="engagement-badge engagement-{{ $insight->engagement_score >= 70 ? 'high' : ($insight->engagement_score >= 40 ? 'medium' : 'low') }}">Score: {{ number_format($insight->engagement_score, 0) }}</span>
            <span class="ai-meta">Updated {{ $insight->last_calculated_at?->diffForHumans() }}</span>
        </div>
        <a href="{{ route('leads.ai-insight.show', [$site, $visitor->visitor_uuid]) }}" class="link-journey">View full AI insight</a>
        <form action="{{ route('leads.ai-insights.refresh-one', [$site, $visitor->visitor_uuid]) }}" method="post" class="ai-refresh-inline">
            @csrf
            <button type="submit" class="btn-link">Refresh</button>
        </form>
    @else
        <p class="ai-no-insight">No AI insight yet.</p>
        <form action="{{ route('leads.ai-insights.refresh-one', [$site, $visitor->visitor_uuid]) }}" method="post">
            @csrf
            <button type="submit" class="btn-primary">Generate insight</button>
        </form>
    @endif
</section>
