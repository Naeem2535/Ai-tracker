<?php

namespace App\Jobs;

use App\Models\Visitor;
use App\Services\Ai\AiInsightService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessVisitorAiInsightJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $visitorId
    ) {}

    public function handle(AiInsightService $aiInsightService): void
    {
        $visitor = Visitor::find($this->visitorId);
        if (! $visitor) {
            return;
        }

        $aiInsightService->generateAndStore($visitor);
    }
}
