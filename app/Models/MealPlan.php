<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealPlan extends Model
{
    protected $primaryKey = 'meal_plan_id';

    protected $fillable = [
        'user_id',
        'weekly_budget',
        'start_date',
        'plan_data'
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'plan_data' => 'array',
            'start_date' => 'date',
        ];
    }

    /**
     * Get the user who owns this meal plan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
