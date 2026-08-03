<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Recipe extends Model
{
    protected $primaryKey = 'recipe_id';

    protected $fillable = [
        'title',
        'description',
        'ingredients',
        'steps',
        'estimated_cost',
        'cooking_time',
        'cooking_tool',
        'nutritional_info',
        'image_url',
        'is_ai_generated',
        'is_public',
        'user_id'
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'ingredients' => 'array',
            'steps' => 'array',
            'nutritional_info' => 'array',
            'is_ai_generated' => 'boolean',
            'is_public' => 'boolean',
        ];
    }

    /**
     * Get the user that created the recipe.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get the users that saved this recipe.
     */
    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_recipes', 'recipe_id', 'user_id');
    }
}
