<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\MealPlannerController;
use Illuminate\Support\Facades\Route;

// Public Guest Routes
Route::get('/', [RecipeController::class, 'welcome'])->name('welcome');
Route::get('/trial', [RecipeController::class, 'showTrialGenerator'])->name('recipes.trial');
Route::post('/trial', [RecipeController::class, 'generateTrial'])->name('recipes.trial.generate');
Route::get('/trial/preview', [RecipeController::class, 'previewTrialGenerator'])->name('recipes.trial.preview');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Password Reset Routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Recipes Catalog & Details
    Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
    Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
    Route::get('/my-recipes', [RecipeController::class, 'myRecipes'])->name('recipes.my-recipes');
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
    Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');

    // AI Recipe Generator
    Route::get('/generator', [RecipeController::class, 'showGenerator'])->name('recipes.generator');
    Route::post('/generator', [RecipeController::class, 'generate'])->name('recipes.generate')->middleware('throttle:ai-generator');
    Route::get('/generator/preview', [RecipeController::class, 'previewGenerator'])->name('recipes.generator.preview');
    Route::post('/generator/save', [RecipeController::class, 'saveGenerated'])->name('recipes.generator.save');
    Route::post('/generator/cancel', [RecipeController::class, 'cancelGenerated'])->name('recipes.generator.cancel');

    // Favorites / Bookmarks
    Route::get('/favorites', [RecipeController::class, 'favorites'])->name('saved-recipes.index');
    Route::post('/recipes/{recipe}/favorite', [RecipeController::class, 'saveFavorite'])->name('recipes.favorite');
    Route::post('/recipes/{recipe}/unfavorite', [RecipeController::class, 'removeFavorite'])->name('recipes.favorite.remove');

    // AI Meal Planner
    Route::get('/meal-planner', [MealPlannerController::class, 'index'])->name('meal-planner.index');
    Route::post('/meal-planner', [MealPlannerController::class, 'generate'])->name('meal-planner.generate')->middleware('throttle:ai-planner');
    Route::delete('/meal-planner/{mealPlan}', [MealPlannerController::class, 'destroy'])->name('meal-planner.destroy');
});

// Public Recipe Detail (defined at the bottom to avoid matching /recipes/create)
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');
