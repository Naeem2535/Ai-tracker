<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Site extends Model
{
    protected $fillable = ['name', 'domain', 'api_key'];

    public function visitors(): HasMany
    {
        return $this->hasMany(Visitor::class);
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class);
    }

    public static function findByApiKey(?string $key): ?self
    {
        if (empty($key)) {
            return null;
        }
        return self::where('api_key', $key)->first();
    }

    public static function getOrCreateDefault(): self
    {
        $site = self::first();
        if ($site) {
            return $site;
        }
        return self::create([
            'name' => 'Default Site',
            'domain' => parse_url(config('app.url'), PHP_URL_HOST),
            'api_key' => Str::random(32),
        ]);
    }
}
