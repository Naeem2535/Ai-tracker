@extends('layouts.app')

@section('title', 'Lead – ' . Str::limit($visitor->visitor_uuid, 12))

@section('content')
<div class="lead-detail-wrap">
    <div class="lead-detail-inner">
        <header class="dashboard-header lead-detail-header">
            <a href="{{ route('leads.index', ['site_id' => $site->id]) }}" class="back-link">← Leads</a>
            <h1>Lead: <code>{{ $visitor->visitor_uuid }}</code></h1>
            <p>First: {{ $visitor->first_seen_at->format('M d, Y H:i') }} · Last: {{ $visitor->last_seen_at->format('M d, Y H:i') }}</p>
            @if($visitor->source_label || $visitor->utm_source)
                <p class="lead-meta">Source: <strong>{{ $visitor->source_label ?? 'Direct' }}</strong>
                    @if($visitor->utm_source) <span class="utm-tag">utm: {{ $visitor->utm_source }}{{ $visitor->utm_medium ? ' / ' . $visitor->utm_medium : '' }}</span>@endif
                </p>
            @endif
            @if($visitor->ip_address)
                <p class="lead-meta">IP: <code>{{ $visitor->ip_address }}</code></p>
            @endif
        </header>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <section class="card">
            <h2 class="card-title">Lead form (name, email, phone)</h2>
            <p class="form-hint">Ye fields visitor list / website par form submit se automatically fill hoti hain — zaroorat par edit karke Save lead kar sakte hain.</p>
            <form action="{{ route('leads.update', [$site, $visitor->visitor_uuid]) }}" method="post">
                @csrf
                @method('put')
                <div class="form-row">
                    <label class="form-label">Name</label>
                    <input type="text" name="lead_name" value="{{ old('lead_name', $visitor->lead_name) }}" placeholder="Name" class="form-input">
                </div>
                <div class="form-row">
                    <label class="form-label">Email</label>
                    <input type="email" name="lead_email" value="{{ old('lead_email', $visitor->lead_email) }}" placeholder="Email" class="form-input">
                </div>
                <div class="form-row">
                    <label class="form-label">Phone</label>
                    <input type="text" name="lead_phone" value="{{ old('lead_phone', $visitor->lead_phone) }}" placeholder="Phone" class="form-input">
                </div>
                <div class="form-row">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="2" placeholder="Notes" class="form-input form-textarea">{{ old('notes', $visitor->notes) }}</textarea>
                </div>
                <button type="submit" class="btn-primary">Save lead</button>
            </form>
        </section>

        @include('dashboard.partials.ai-insight-card')

        <section class="card">
            <h2 class="card-title">User journey (pages, time, interest, search)</h2>
            <div class="journey-list">
                @foreach($events as $e)
                    @if($e->event_type === 'page_view')
                        <div class="journey-item journey-page">
                            <span>📄</span>
                            <strong>Page:</strong>
                            <a href="{{ $e->page_url }}" target="_blank" rel="noopener" class="journey-link">{{ $e->page_title ?: $e->page_url }}</a>
                            <span class="journey-time-right">{{ $e->created_at->format('M d H:i:s') }}</span>
                        </div>
                    @elseif($e->event_type === 'page_leave' && $e->time_spent_seconds !== null)
                        <div class="journey-item journey-time">
                            <span>⏱</span>
                            <strong>Time on page:</strong> {{ $e->time_spent_seconds }} sec
                            <span class="journey-time-right">{{ $e->created_at->format('H:i:s') }}</span>
                        </div>
                    @elseif($e->event_type === 'click')
                        <div class="journey-item journey-interest">
                            <span>👆</span>
                            <strong>Interest:</strong> {{ Str::limit($e->event_value, 100) }}
                            <span class="journey-time-right">{{ $e->created_at->format('H:i:s') }}</span>
                        </div>
                    @elseif($e->event_type === 'search')
                        <div class="journey-item journey-search">
                            <span>🔍</span>
                            <strong>Search:</strong> {{ $e->event_value }}
                            <span class="journey-time-right">{{ $e->created_at->format('H:i:s') }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
            @if($events->isEmpty())
                <p class="journey-empty">No events yet.</p>
            @endif
        </section>
    </div>
</div>
@endsection
