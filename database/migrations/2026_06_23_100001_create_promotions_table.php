<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('message');
            $table->boolean('send_email')->default(false);
            $table->boolean('send_sms')->default(false);
            $table->string('status')->default('pending');
            $table->unsignedInteger('total_recipients')->default(0);
            $table->unsignedInteger('emails_sent')->default(0);
            $table->unsignedInteger('sms_sent')->default(0);
            $table->unsignedInteger('emails_failed')->default(0);
            $table->unsignedInteger('sms_failed')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
