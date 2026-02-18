<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tracking\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\Ai\AiInsightController;

Route::get('/', [HomeController::class, 'index']);
Route::post('/track', [EventController::class, 'store']);

Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
Route::post('/leads/sites', [LeadController::class, 'storeSite'])->name('leads.sites.store');
Route::get('/leads/ai-insights', [AiInsightController::class, 'index'])->name('leads.ai-insights.index');
Route::post('/leads/ai-insights/refresh', [AiInsightController::class, 'refreshAll'])->name('leads.ai-insights.refresh');
Route::post('/leads/ai-insights/refresh/{site}/{visitorUuid}', [AiInsightController::class, 'refreshOne'])->name('leads.ai-insights.refresh-one');
Route::get('/leads/{site}/{visitorUuid}', [LeadController::class, 'show'])->name('leads.show');
Route::put('/leads/{site}/{visitorUuid}', [LeadController::class, 'update'])->name('leads.update');
Route::get('/leads/{site}/{visitorUuid}/ai-insight', [AiInsightController::class, 'show'])->name('leads.ai-insight.show');

