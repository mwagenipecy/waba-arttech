<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photographer_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('photographer_registration_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('path');
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photographer_photos');
    }
};
