# AI Tracker

Laravel-based visitor tracking system with AI-powered insights.

## Features

- Visitor tracking (page views, clicks, search, time on page)
- Lead capture with automatic form fill
- Referral and UTM source tracking
- **AI Insights**: activity summaries, behavior insights, risk detection, engagement score, and recommendations

## Requirements

- PHP 8.2+
- Composer
- MySQL / SQLite

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
```

Configure `.env` (database, optional `OPENAI_API_KEY` for AI summaries).

## Run

```bash
php artisan serve
php artisan queue:work   # for AI insight jobs
```

## AI Insights

- Dashboard: `/leads/ai-insights`
- Refresh via "Refresh insights" or: `php artisan ai:insights`
- Hourly schedule updates insights automatically.
