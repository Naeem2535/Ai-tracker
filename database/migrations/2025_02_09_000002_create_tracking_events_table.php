<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->string('visitor_uuid', 64)->index();
            $table->string('event_type', 32); // page_view, page_leave, click, search, scroll
            $table->text('event_value')->nullable();
            $table->text('page_url')->nullable();
            $table->string('page_title', 500)->nullable();
            $table->unsignedInteger('time_spent_seconds')->nullable();
            $table->text('referrer')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::table('tracking_events', function (Blueprint $table) {
            $table->index(['site_id', 'visitor_uuid', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
    }
};
