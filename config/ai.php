<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AI Provider
    |--------------------------------------------------------------------------
    | Supported: "rule_based", "openai"
    | rule_based: No API key needed; uses rules and heuristics for insights.
    | openai: Set OPENAI_API_KEY in .env for AI-generated summaries.
    */
    'provider' => env('AI_INSIGHT_PROVIDER', 'rule_based'),

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    ],

];
