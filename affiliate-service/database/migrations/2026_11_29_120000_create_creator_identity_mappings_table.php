<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creator_identity_mappings', function (Blueprint $table) {
            $table->id();
            $table->uuid('keycloak_sub')->unique();
            $table->string('creator_id', 100)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('creator_identity_mappings');
    }
};
