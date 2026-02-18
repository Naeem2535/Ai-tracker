<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Visitor extends Model
{
    protected $fillable = [
        'site_id', 'visitor_uuid', 'ip_address', 'user_agent',
        'referrer_url', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'source_label',
        'first_seen_at', 'last_seen_at',
        'lead_name', 'lead_email', 'lead_phone', 'notes'
    ];

    protected $casts = [
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class, 'visitor_uuid', 'visitor_uuid')
            ->where('tracking_events.site_id', $this->site_id);
    }

    public function aiInsight(): HasOne
    {
        return $this->hasOne(VisitorAiInsight::class);
    }
}
