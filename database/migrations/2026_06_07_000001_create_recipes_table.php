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
        Schema::create('recipes', function (Blueprint $table) {
            $table->increments('recipe_id');
            $table->string('title', 100);
            $table->text('description')->nullable();
            $table->json('ingredients');
            $table->json('steps');
            $table->unsignedInteger('estimated_cost')->default(0);
            $table->unsignedSmallInteger('cooking_time')->default(0); // in minutes
            $table->string('cooking_tool', 50); // e.g., 'Rice Cooker', 'Kompor Gas', etc.
            $table->json('nutritional_info')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_ai_generated')->default(false);
            $table->unsignedInteger('user_id')->nullable();
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
