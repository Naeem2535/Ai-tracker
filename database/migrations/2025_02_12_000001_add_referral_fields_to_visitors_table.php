<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visitors', function (Blueprint $table) {
            $table->text('referrer_url')->nullable()->after('user_agent');
            $table->string('utm_source', 255)->nullable()->after('referrer_url');
            $table->string('utm_medium', 255)->nullable()->after('utm_source');
            $table->string('utm_campaign', 255)->nullable()->after('utm_medium');
            $table->string('utm_term', 255)->nullable()->after('utm_campaign');
            $table->string('utm_content', 255)->nullable()->after('utm_term');
            $table->string('source_label', 128)->nullable()->after('utm_content')->comment('Friendly name: Facebook, LinkedIn, Google, Direct');
        });
    }

    public function down(): void
    {
        Schema::table('visitors', function (Blueprint $table) {
            $table->dropColumn([
                'referrer_url', 'utm_source', 'utm_medium', 'utm_campaign',
                'utm_term', 'utm_content', 'source_label'
            ]);
        });
    }
};
