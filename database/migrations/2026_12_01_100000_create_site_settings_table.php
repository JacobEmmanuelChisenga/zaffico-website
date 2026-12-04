<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->default('site')->unique();
            $table->string('legal_name');
            $table->string('tagline')->nullable();
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->text('intro')->nullable();
            $table->text('summary')->nullable();
            $table->text('about')->nullable();
            $table->string('buy_online_url')->nullable();
            $table->json('contact')->nullable();
            $table->json('social')->nullable();
            $table->text('investor_lead')->nullable();
            $table->string('luse_url')->nullable();
            $table->string('investor_contact_email')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
