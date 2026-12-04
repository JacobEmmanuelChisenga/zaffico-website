<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('background_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->default('background')->unique();
            $table->string('intro_eyebrow')->nullable();
            $table->string('intro_title')->nullable();
            $table->text('intro_body')->nullable();
            $table->json('facts')->nullable();
            $table->timestamps();
        });

        Schema::create('company_milestones', function (Blueprint $table) {
            $table->id();
            $table->string('year', 16);
            $table->string('date_label')->nullable();
            $table->string('title');
            $table->string('image');
            $table->string('image_alt')->nullable();
            $table->boolean('image_contain')->default(false);
            $table->longText('body')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_milestones');
        Schema::dropIfExists('background_pages');
    }
};
