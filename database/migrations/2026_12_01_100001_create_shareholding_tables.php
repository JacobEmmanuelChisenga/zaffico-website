<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shareholding_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->default('shareholding')->unique();
            $table->string('lead');
            $table->json('intro_paragraphs');
            $table->timestamps();
        });

        Schema::create('shareholding_entries', function (Blueprint $table) {
            $table->id();
            $table->string('short_name');
            $table->string('name');
            $table->unsignedTinyInteger('percent');
            $table->text('detail')->nullable();
            $table->string('color', 7)->default('#586f3d');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shareholding_entries');
        Schema::dropIfExists('shareholding_pages');
    }
};
