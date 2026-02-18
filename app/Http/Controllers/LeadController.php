<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $siteId = $request->get('site_id');
        $site = $siteId ? Site::find($siteId) : Site::getOrCreateDefault();
        $sites = Site::orderBy('name')->get();

        $leads = Visitor::where('site_id', $site->id)
            ->with(['trackingEvents' => function ($q) {
                $q->orderBy('created_at');
            }])
            ->orderByDesc('last_seen_at')
            ->paginate(20);

        $referralStats = Visitor::where('site_id', $site->id)
            ->selectRaw('source_label, count(*) as total')
            ->groupBy('source_label')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($r) => ['source' => $r->source_label ?? 'Direct', 'total' => (int) $r->total]);

        return view('dashboard.leads', compact('leads', 'site', 'sites', 'referralStats'));
    }

    public function show(Site $site, string $visitorUuid)
    {
        $visitor = Visitor::where('site_id', $site->id)
            ->where('visitor_uuid', $visitorUuid)
            ->firstOrFail();

        $events = $visitor->trackingEvents()->orderBy('created_at')->get();

        return view('dashboard.lead-detail', compact('visitor', 'events', 'site'));
    }

    public function update(Request $request, Site $site, string $visitorUuid)
    {
        $visitor = Visitor::where('site_id', $site->id)
            ->where('visitor_uuid', $visitorUuid)
            ->firstOrFail();

        $visitor->update($request->validate([
            'lead_name' => 'nullable|string|max:255',
            'lead_email' => 'nullable|email',
            'lead_phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]));
            
        return redirect()
            ->route('leads.show', [$site, $visitorUuid])
            ->with('success', 'Lead updated.');
    }

    public function storeSite(Request $request)
    {
        $request->validate([
            'website_url' => 'required|url',
            'site_name' => 'nullable|string|max:255',
        ]);
        
        $url = $request->input('website_url');
        $parsed = parse_url($url);
        $domain = isset($parsed['host']) ? $parsed['host'] : $url;
        $name = $request->filled('site_name') ? $request->input('site_name') : $domain;
                     
        $site = Site::create([
            'name' => $name,
            'domain' => $domain,
            'api_key' => Str::random(32),
        ]);

        return redirect()
            ->route('leads.index', ['site_id' => $site->id])
            ->with('success', 'Site added. Now paste the script given below on that website..');
    }
}
