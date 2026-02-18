<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_ai_insights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_id')->constrained('visitors')->cascadeOnDelete();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->text('activity_summary')->nullable();
            $table->json('behavior_insights')->nullable();
            $table->json('risk_detection')->nullable();
            $table->decimal('engagement_score', 5, 2)->nullable()->comment('0-100');
            $table->json('profile_analysis')->nullable();
            $table->json('recommendations')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('last_calculated_at')->nullable();
            $table->timestamps();
        });

        Schema::table('visitor_ai_insights', function (Blueprint $table) {
            $table->unique('visitor_id');
            $table->index(['site_id', 'last_calculated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_ai_insights');
    }
};
