<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('brand_id')
                ->constrained('brands')
                ->restrictOnDelete();

            $table->string('name', 200);

            $table->string('sku', 100)->nullable();

            $table->text('description')->nullable();

            $table->unsignedBigInteger('price')->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(['brand_id', 'sku']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
