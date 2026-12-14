<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creator_campaigns', function (Blueprint $table) {
            $table->id();

            $table->string('creator_id', 100);

            $table->string('campaign_id', 100);

            $table->string('status', 20)->default('active');

            $table->timestamp('joined_at')->nullable();

            $table->timestamps();

            $table->foreign('creator_id')
                ->references('creator_id')
                ->on('creators')
                ->restrictOnDelete();

            $table->foreign('campaign_id')
                ->references('campaign_id')
                ->on('campaigns')
                ->restrictOnDelete();

            $table->unique(['creator_id', 'campaign_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('creator_campaigns');
    }
};
