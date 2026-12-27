<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ext_hearth_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->boolean('published')->default(false);
            $table->unsignedTinyInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('ext_hearth_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('ext_hearth_pages')->cascadeOnDelete();
            $table->string('type');
            $table->json('settings');
            $table->unsignedTinyInteger('sort')->default(0);
            $table->timestamps();
            $table->index(['page_id', 'sort']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ext_hearth_blocks');
        Schema::dropIfExists('ext_hearth_pages');
    }
};