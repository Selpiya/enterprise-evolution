<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_products', function (Blueprint $table) {
            $table->id();

            $table->string('campaign_id', 100);

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->timestamps();

            $table->foreign('campaign_id')
                ->references('campaign_id')
                ->on('campaigns')
                ->cascadeOnDelete();

            $table->unique(['campaign_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_products');
    }
};
