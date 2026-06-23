<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photographer_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('gender')->nullable();
            $table->date('dob');
            $table->string('phone');
            $table->string('email')->unique();
            $table->string('address')->nullable();
            $table->string('nationality')->nullable();
            $table->boolean('has_id')->default(false);
            $table->string('id_number')->nullable();
            $table->string('experience')->nullable();
            $table->string('camera')->nullable();
            $table->string('professional_status')->nullable();
            $table->json('specialties')->nullable();
            $table->string('social_links')->nullable();
            $table->boolean('prior_exhibition')->default(false);
            $table->text('prior_details')->nullable();
            $table->text('motivation');
            $table->boolean('consent')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photographer_registrations');
    }
};
