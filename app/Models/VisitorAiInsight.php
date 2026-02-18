<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorAiInsight extends Model
{
    protected $table = 'visitor_ai_insights';

    protected $fillable = [
        'visitor_id',
        'site_id',
        'activity_summary',
        'behavior_insights',
        'risk_detection',
        'engagement_score',
        'profile_analysis',
        'recommendations',
        'metadata',
        'last_calculated_at',
    ];

    protected $casts = [
        'behavior_insights' => 'array',
        'risk_detection' => 'array',
        'profile_analysis' => 'array',
        'recommendations' => 'array',
        'metadata' => 'array',
        'engagement_score' => 'decimal:2',
        'last_calculated_at' => 'datetime',
    ];

    public function visitor(): BelongsTo
    {
        return $this->belongsTo(Visitor::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
