<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_links', function (Blueprint $table) {
            $table->id();

            $table->string('link_id', 100)->unique();

            $table->string('creator_id', 100);

            $table->string('campaign_id', 100);

            $table->string('affiliate_code', 100)->unique();

            $table->text('affiliate_url');

            $table->string('status', 20)->default('active');

            $table->uuid('created_by_keycloak_sub')->nullable();

            $table->timestamps();

            // Link hanya boleh diberikan kepada Creator
            // yang sudah terdaftar pada Campaign.
            $table->foreign(
                ['creator_id', 'campaign_id']
            )->references(
                ['creator_id', 'campaign_id']
            )->on('creator_campaigns')
                ->restrictOnDelete();

            // Satu Creator hanya memiliki satu link
            // untuk setiap Campaign.
            $table->unique([
                'creator_id',
                'campaign_id',
            ]);

            $table->index([
                'creator_id',
                'status',
            ]);

            $table->index([
                'campaign_id',
                'status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_links');
    }
};
