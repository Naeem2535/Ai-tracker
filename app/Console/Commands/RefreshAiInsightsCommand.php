<?php

namespace App\Console\Commands;

use App\Jobs\ProcessVisitorAiInsightJob;
use App\Models\Visitor;
use Illuminate\Console\Command;

class RefreshAiInsightsCommand extends Command
{
    protected $signature = 'ai:insights
                            {--site= : Only process visitors for this site ID}
                            {--hours=24 : Consider visitors active in the last N hours}
                            {--limit=100 : Max visitors to process per run}';

    protected $description = 'Refresh AI insights for visitors with recent activity (run via schedule or manually)';

    public function handle(): int
    {
        $siteId = $this->option('site');
        $hours = (int) $this->option('hours');
        $limit = (int) $this->option('limit');

        $query = Visitor::query()
            ->where('last_seen_at', '>=', now()->subHours($hours))
            ->orderByDesc('last_seen_at')
            ->limit($limit);

        if ($siteId !== null) {
            $query->where('site_id', $siteId);
        }

        $visitors = $query->get();
        $this->info('Dispatching AI insight jobs for ' . $visitors->count() . ' visitor(s).');

        foreach ($visitors as $visitor) {
            ProcessVisitorAiInsightJob::dispatch($visitor->id);
        }

        return self::SUCCESS;
    }
}
