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
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('ingredients');
            $table->json('steps');
            $table->integer('estimated_cost')->default(0);
            $table->integer('cooking_time')->default(0); // in minutes
            $table->string('cooking_tool'); // e.g., 'Rice Cooker', 'Kompor Gas', etc.
            $table->json('nutritional_info')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_ai_generated')->default(false);
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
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
