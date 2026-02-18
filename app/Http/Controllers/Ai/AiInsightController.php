<?php

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessVisitorAiInsightJob;
use App\Models\Site;
use App\Models\Visitor;
use App\Models\VisitorAiInsight;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiInsightController extends Controller
{
    public function index(Request $request): View
    {
        $siteId = $request->get('site_id');
        $site = $siteId ? Site::find($siteId) : Site::getOrCreateDefault();
        $sites = Site::orderBy('name')->get();

        $insights = VisitorAiInsight::where('site_id', $site->id)
            ->with('visitor')
            ->orderByDesc('last_calculated_at')
            ->paginate(20);

        return view('dashboard.ai-insights', compact('insights', 'site', 'sites'));
    }

    public function show(Site $site, string $visitorUuid): View
    {
        $visitor = Visitor::where('site_id', $site->id)
            ->where('visitor_uuid', $visitorUuid)
            ->firstOrFail();

        $insight = $visitor->aiInsight;

        return view('dashboard.ai-insight-show', compact('visitor', 'insight', 'site'));
    }

    public function refreshOne(Site $site, string $visitorUuid)
    {
        $visitor = Visitor::where('site_id', $site->id)
            ->where('visitor_uuid', $visitorUuid)
            ->firstOrFail();
        ProcessVisitorAiInsightJob::dispatch($visitor->id);

        return redirect()
            ->route('leads.ai-insight.show', [$site, $visitorUuid])
            ->with('success', 'AI insights refresh queued for this visitor.');
    }

    public function refreshAll(Request $request)
    {
        $siteId = $request->input('site_id');
        $site = $siteId ? Site::find($siteId) : Site::getOrCreateDefault();

        $visitors = Visitor::where('site_id', $site->id)
            ->orderByDesc('last_seen_at')
            ->limit(50)
            ->get();

        foreach ($visitors as $visitor) {
            ProcessVisitorAiInsightJob::dispatch($visitor->id);
        }

        return redirect()
            ->route('leads.ai-insights.index', ['site_id' => $site->id])
            ->with('success', 'AI insights refresh queued for ' . $visitors->count() . ' visitor(s).');
    }
}
