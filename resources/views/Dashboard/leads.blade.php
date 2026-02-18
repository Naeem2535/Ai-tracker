@extends('layouts.app')

@section('title', 'Leads – AI Track')

@section('content')
<div class="dashboard-wrap">
    <div class="dashboard-inner">
        <header class="dashboard-header">
            <h1 class="dashboard-title">AI Track – Leads</h1>
            <p class="dashboard-desc">Visitor journey & lead list · IP & auto lead fill by form · <a href="{{ route('leads.ai-insights.index', ['site_id' => $site->id]) }}" class="link-journey">AI Insights</a></p>
        </header>

        @if(session('success')) 
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card add-site-card">
            <h2 class="card-title">Attached the any other website</h2>
            <form action="{{ route('leads.sites.store') }}" method="post" class="add-site-form">
                @csrf
                <div class="form-row">
                    <label class="form-label">Website URL <span class="required">*</span></label>
                    <input type="url" name="website_url" class="form-input" placeholder="https://example.com" required>
                </div>
                <div class="form-row">
                    <label class="form-label">Site name (optional)</label>
                    <input type="text" name="site_name" class="form-input" placeholder="e.g. My Blog">
                </div>
                <button type="submit" class="btn-primary">Add site & get embed code</button>
            </form>
        </div>

        @if($referralStats->isNotEmpty())
        <div class="card referral-card">
            <h2 class="card-title">Referral / Source (Visitor kahan se aaya)</h2>
            <div class="referral-stats">
                @foreach($referralStats as $stat)
                    <span class="referral-badge">{{ $stat['source'] }}: <strong>{{ $stat['total'] }}</strong></span>
                @endforeach
            </div>
        </div>
        @endif

        <div class="dashboard-toolbar">
            <form method="get" class="site-form">
                <label class="form-label">Site:</label>
                <select name="site_id" onchange="this.form.submit()" class="site-select">
                    @foreach($sites as $s)
                        <option value="{{ $s->id }}" {{ $s->id == $site->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </form>
            <div class="embed-box">
                <strong>Embed code (copy it and paste it where indicated below):</strong>
                <code class="embed-code">&lt;script src="{{ url('/js/tracker.js') }}?key={{ $site->api_key }}"&gt;&lt;/script&gt;</code>
             
            </div>
        </div>

        <div class="leads-card">
            <table class="leads-table">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Source</th>
                        <th>IP</th>
                        <th>First seen</th>
                        <th>Last seen</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr>
                            <td><code class="visitor-code">{{ Str::limit($lead->visitor_uuid, 24) }}</code></td>
                            <td><span class="source-label">{{ $lead->source_label ?? 'Direct' }}</span></td>
                            <td>{{ $lead->ip_address ?? '—' }}</td>
                            <td>{{ $lead->first_seen_at->format('M d, H:i') }}</td>
                            <td>{{ $lead->last_seen_at->format('M d, H:i') }}</td>
                            <td>{{ $lead->lead_name ?? '—' }}</td>
                            <td>{{ $lead->lead_email ?? '—' }}</td>
                            <td>{{ $lead->lead_phone ?? '—' }}</td>
                            <td>
                                <a href="{{ route('leads.show', [$site, $lead->visitor_uuid]) }}" class="link-journey">View journey</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-cell">empty</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $leads->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
