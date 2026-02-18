@extends('layouts.app')

@section('title', 'AI Insights – ' . $site->name)

@section('content')
<div class="dashboard-wrap ai-dashboard-wrap">
    <div class="dashboard-inner">
        <header class="dashboard-header">
            <a href="{{ route('leads.index', ['site_id' => $site->id]) }}" class="back-link">← Leads</a>
            <h1 class="dashboard-title">AI Insights</h1>
            <p class="dashboard-desc">AI-generated activity summaries, behavior insights, and recommendations per visitor.</p>
        </header>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="dashboard-toolbar">
            <form action="{{ route('leads.ai-insights.index') }}" method="get" class="site-form">
                <label class="form-label">Site</label>
                <select name="site_id" class="site-select" onchange="this.form.submit()">
                    @foreach($sites as $s)
                        <option value="{{ $s->id }}" {{ $s->id == $site->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('leads.ai-insights.refresh') }}" method="post" class="ai-refresh-form">
                @csrf
                <input type="hidden" name="site_id" value="{{ $site->id }}">
                <button type="submit" class="btn-primary">Refresh insights (queue)</button>
            </form>
        </div>

        <div class="leads-card ai-insights-card">
            <table class="leads-table ai-insights-table">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Engagement</th>
                        <th>Summary</th>
                        <th>Last calculated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($insights as $insight)
                        <tr>
                            <td>
                                <a href="{{ route('leads.show', [$site, $insight->visitor->visitor_uuid]) }}" class="link-journey">{{ Str::limit($insight->visitor->visitor_uuid, 12) }}</a>
                                @if($insight->visitor->lead_name)
                                    <span class="ai-lead-name">{{ $insight->visitor->lead_name }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="engagement-badge engagement-{{ $insight->engagement_score >= 70 ? 'high' : ($insight->engagement_score >= 40 ? 'medium' : 'low') }}">
                                    {{ number_format($insight->engagement_score, 0) }}
                                </span>
                            </td>
                            <td class="ai-summary-cell">{{ Str::limit($insight->activity_summary, 80) }}</td>
                            <td class="text-muted">{{ $insight->last_calculated_at?->diffForHumans() ?? '—' }}</td>
                            <td>
                                <a href="{{ route('leads.ai-insight.show', [$site, $insight->visitor->visitor_uuid]) }}" class="link-journey">View</a>
                                <form action="{{ route('leads.ai-insights.refresh-one', [$site, $insight->visitor->visitor_uuid]) }}" method="post" class="ai-refresh-inline">
                                    @csrf
                                    <button type="submit" class="btn-link">Refresh</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">No AI insights yet. Run “Refresh insights” or wait for the hourly job.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination-wrap">
                {{ $insights->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
