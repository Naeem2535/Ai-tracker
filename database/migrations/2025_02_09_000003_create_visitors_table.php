<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->string('visitor_uuid', 64)->index();
            $table->timestamp('first_seen_at')->useCurrent();
            $table->timestamp('last_seen_at')->useCurrent();
            $table->string('lead_name')->nullable();
            $table->string('lead_email')->nullable();
            $table->string('lead_phone')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::table('visitors', function (Blueprint $table) {
            $table->unique(['site_id', 'visitor_uuid']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
