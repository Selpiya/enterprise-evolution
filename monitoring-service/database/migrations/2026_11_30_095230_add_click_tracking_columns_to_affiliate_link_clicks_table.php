<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('affiliate_link_clicks', function (Blueprint $table) {

            $table->uuid('click_id')->unique()->after('id');

            $table->string('link_id', 100)->after('click_id');

            $table->string('affiliate_code', 100)->after('link_id');

            $table->string('creator_id', 100)->after('affiliate_code');

            $table->string('campaign_id', 100)->after('creator_id');

            $table->timestamp('clicked_at')->after('campaign_id');

            $table->index([
                'creator_id',
                'clicked_at',
            ]);

            $table->index([
                'campaign_id',
                'clicked_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('affiliate_link_clicks', function (Blueprint $table) {

            $table->dropUnique(['click_id']);

            $table->dropIndex(['creator_id', 'clicked_at']);

            $table->dropIndex(['campaign_id', 'clicked_at']);

            $table->dropColumn([
                'click_id',
                'link_id',
                'affiliate_code',
                'creator_id',
                'campaign_id',
                'clicked_at',
            ]);
        });
    }
};
