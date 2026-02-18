<?php

namespace App\Http\Controllers\Tracking;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\TrackingEvent;
use App\Models\Visitor;
use App\Services\ReferralSource;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function store(Request $request)
    {
        $apiKey = $request->header('X-Site-Key') ?? $request->input('api_key');
        $visitorUuid = $request->input('visitor_uuid') ?? session('visitor_uuid');

        if (!$visitorUuid) {
            return response()->json(['error' => 'visitor_uuid required'], 422);
        }

        $site = $apiKey ? Site::findByApiKey($apiKey) : Site::getOrCreateDefault();
        if (!$site) {
            return response()->json(['error' => 'Invalid api_key'], 403);
        }

        $ip = $request->ip();
        $userAgent = $request->userAgent();
        $referrer = $request->input('referrer');
        $utmSource = $request->input('utm_source');
        $utmMedium = $request->input('utm_medium');
        $utmCampaign = $request->input('utm_campaign');
        $utmTerm = $request->input('utm_term');
        $utmContent = $request->input('utm_content');

        $visitor = Visitor::updateOrCreate(
            [
                'site_id' => $site->id,
                'visitor_uuid' => $visitorUuid,
            ],
            [
                'last_seen_at' => now(),
                'ip_address' => $ip,
                'user_agent' => $userAgent,
            ]
        );

        // Referral: set only on first touch (when source not yet set)
        $hasReferralInput = $referrer || $utmSource || $utmMedium || $utmCampaign;
        if ($hasReferralInput && empty($visitor->source_label) && empty($visitor->referrer_url)) {
            $visitor->update([
                'referrer_url' => $referrer ? substr($referrer, 0, 2048) : null,
                'utm_source' => $utmSource ? substr($utmSource, 0, 255) : null,
                'utm_medium' => $utmMedium ? substr($utmMedium, 0, 255) : null,
                'utm_campaign' => $utmCampaign ? substr($utmCampaign, 0, 255) : null,
                'utm_term' => $utmTerm ? substr($utmTerm, 0, 255) : null,
                'utm_content' => $utmContent ? substr($utmContent, 0, 255) : null,
                'source_label' => ReferralSource::getSourceLabel($referrer, $utmSource, $utmMedium),
            ]);
        }

        $eventType = $request->input('type', 'page_view');

        // Form submit: user ne email/name/phone bhara – lead auto fill
        if ($eventType === 'form_submit') {
            $updates = [];
            if ($request->filled('lead_name')) {
                $updates['lead_name'] = $request->input('lead_name');
            }
            if ($request->filled('lead_email')) {
                $updates['lead_email'] = $request->input('lead_email');
            }
            if ($request->filled('lead_phone')) {
                $updates['lead_phone'] = $request->input('lead_phone');
            }
            if (!empty($updates)) {
                $visitor->update($updates);
            }
        }

        TrackingEvent::create([
            'site_id' => $site->id,
            'visitor_uuid' => $visitorUuid,
            'event_type' => $eventType,
            'event_value' => $request->input('value'),
            'page_url' => $request->input('url'),
            'page_title' => $request->input('page_title'),
            'time_spent_seconds' => $request->input('time_spent_seconds'),
            'referrer' => $request->input('referrer'),
        ]);

        return response()->json(['status' => 'ok']);
    }
}
