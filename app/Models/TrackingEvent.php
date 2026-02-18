<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingEvent extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'site_id', 'visitor_uuid', 'event_type', 'event_value',
        'page_url', 'page_title', 'time_spent_seconds', 'referrer'
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }
}
