<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\SavedRecipe;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{
    /**
     * Show the landing page.
     */
    public function welcome()
    {
        // Get 3 random recipes to feature
        $featuredRecipes = Recipe::inRandomOrder()->limit(3)->get();
        return view('welcome', compact('featuredRecipes'));
    }

    /**
     * Display a listing of recipes.
     */
    public function index(Request $request)
    {
        $query = Recipe::with('user')->where('is_public', true);

        // Search by title or description
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by Cooking Tool
        if ($request->filled('tool') && $request->input('tool') !== 'Semua') {
            $query->where('cooking_tool', $request->input('tool'));
        }

        // Filter by Budget / Estimated Cost
        if ($request->filled('budget')) {
            $budget = $request->input('budget');
            if ($budget === 'under-10') {
                $query->where('estimated_cost', '<', 10000);
            } elseif ($budget === '10-25') {
                $query->whereBetween('estimated_cost', [10000, 25000]);
            } elseif ($budget === 'over-25') {
                $query->where('estimated_cost', '>', 25000);
            }
        }

        // Filter by Cooking Time
        if ($request->filled('time')) {
            $time = $request->input('time');
            if ($time === 'quick') {
                $query->where('cooking_time', '<=', 10);
            } elseif ($time === 'medium') {
                $query->whereBetween('cooking_time', [11, 20]);
            } elseif ($time === 'long') {
                $query->where('cooking_time', '>', 20);
            }
        }

        $recipes = $query->latest()->paginate(9)->withQueryString();

        // Available cooking tools for filter dropdown
        $tools = ['Semua', 'Rice Cooker', 'Kompor Gas', 'Wajan', 'Panci', 'Tanpa Alat'];

        return view('recipes.index', compact('recipes', 'tools'));
    }

    /**
     * Show the form for creating a new custom recipe.
     */
    public function create()
    {
        return view('recipes.create');
    }

    /**
     * Store a newly created custom recipe in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'cooking_tool' => ['required', 'string', 'max:50'],
            'cooking_time' => ['required', 'integer', 'min:1'],
            'estimated_cost' => ['required', 'integer', 'min:0'],
            'ingredients' => ['required', 'string'],
            'steps' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        // Parse ingredients: split by newline, trim whitespace, and filter empty lines
        $ingredients = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $request->input('ingredients'))))));
        
        // Parse steps: split by newline, trim whitespace, and filter empty lines
        $steps = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $request->input('steps'))))));

        if (count($ingredients) === 0) {
            return back()->withErrors(['ingredients' => 'Bahan-bahan tidak boleh kosong.'])->withInput();
        }

        if (count($steps) === 0) {
            return back()->withErrors(['steps' => 'Langkah-langkah memasak tidak boleh kosong.'])->withInput();
        }

        // Handle Image Upload
        $imageUrl = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            // Store directly in public/uploads/recipes
            $file->move(public_path('uploads/recipes'), $filename);
            $imageUrl = '/uploads/recipes/' . $filename;
        }

        $recipe = Recipe::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'ingredients' => $ingredients,
            'steps' => $steps,
            'cooking_tool' => $request->input('cooking_tool'),
            'cooking_time' => $request->input('cooking_time'),
            'estimated_cost' => $request->input('estimated_cost'),
            'image_url' => $imageUrl,
            'is_ai_generated' => false,
            'is_public' => $request->boolean('is_public'),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Resep kustom Anda berhasil dibagikan!');
    }

    /**
     * Show the AI Recipe Generator panel.
     */
    public function showGenerator()
    {
        $commonIngredients = [
            'Telur', 'Mie Instan', 'Nasi', 'Tahu', 'Tempe', 
            'Bawang Merah', 'Bawang Putih', 'Cabai', 'Sosis', 'Bakso',
            'Kecap Manis', 'Saus Tiram', 'Sayur Kol', 'Bayam', 'Kangkung',
            'Roti Tawar', 'Keju', 'Mentega', 'Susu', 'Kentang'
        ];

        return view('recipes.generator', compact('commonIngredients'));
    }

    /**
     * Generate a recipe using Gemini AI.
     */
    public function generate(Request $request, GeminiService $gemini)
    {
        set_time_limit(120);

        $request->validate([
            'ingredients' => ['required', 'array', 'min:1'],
            'cooking_tool' => ['required', 'string'],
            'preferences' => ['nullable', 'string', 'max:100'],
        ]);

        $ingredients = $request->input('ingredients');
        $cookingTool = $request->input('cooking_tool');
        $preferences = $request->input('preferences');

        // Call Gemini Service
        $recipeData = $gemini->generateRecipe($ingredients, $cookingTool, $preferences);

        if (!$recipeData) {
            return back()->with('error', 'Gagal menghasilkan resep dari AI. Silakan coba sesaat lagi dengan bahan yang berbeda.')->withInput();
        }

        // Save generated recipe temporarily in session
        session(['pending_ai_recipe' => [
            'title' => $recipeData['title'],
            'description' => $recipeData['description'],
            'ingredients' => $recipeData['ingredients'],
            'steps' => $recipeData['steps'],
            'estimated_cost' => $recipeData['estimated_cost'] ?? 0,
            'cooking_time' => $recipeData['cooking_time'] ?? 0,
            'cooking_tool' => $recipeData['cooking_tool'] ?? $cookingTool,
            'nutritional_info' => $recipeData['nutritional_info'] ?? null,
        ]]);

        return redirect()->route('recipes.generator.preview');
    }

    /**
     * Preview the generated AI recipe before saving.
     */
    public function previewGenerator()
    {
        $recipe = session('pending_ai_recipe');

        if (!$recipe) {
            return redirect()->route('recipes.generator')
                ->with('error', 'Tidak ada resep AI yang sedang ditinjau. Silakan isi kulkas Anda terlebih dahulu.');
        }

        return view('recipes.preview', compact('recipe'));
    }

    /**
     * Save the previewed AI recipe to database.
     */
    public function saveGenerated(Request $request)
    {
        $recipeData = session('pending_ai_recipe');

        if (!$recipeData) {
            return redirect()->route('recipes.generator')
                ->with('error', 'Tidak ada resep AI yang sedang ditinjau.');
        }

        $request->validate([
            'is_public' => ['nullable', 'boolean']
        ]);

        // Save generated recipe in database
        $recipe = Recipe::create([
            'title' => $recipeData['title'],
            'description' => $recipeData['description'],
            'ingredients' => $recipeData['ingredients'],
            'steps' => $recipeData['steps'],
            'estimated_cost' => $recipeData['estimated_cost'] ?? 0,
            'cooking_time' => $recipeData['cooking_time'] ?? 0,
            'cooking_tool' => $recipeData['cooking_tool'],
            'nutritional_info' => $recipeData['nutritional_info'],
            'is_ai_generated' => true,
            'is_public' => $request->boolean('is_public'),
            'user_id' => Auth::id()
        ]);

        // Clear preview session
        session()->forget('pending_ai_recipe');

        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Hore! Resep hasil AI berhasil disimpan ke Resep Saya.')
            ->with('is_new_ai', true);
    }

    /**
     * Cancel and discard the previewed AI recipe.
     */
    public function cancelGenerated()
    {
        session()->forget('pending_ai_recipe');

        return redirect()->route('recipes.generator')
            ->with('success', 'Resep hasil AI telah dibuang.');
    }

    /**
     * Show the Trial AI Recipe Generator page for guests.
     */
    public function showTrialGenerator()
    {
        if (Auth::check()) {
            return redirect()->route('recipes.generator');
        }

        $commonIngredients = [
            'Telur', 'Mie Instan', 'Nasi', 'Tahu', 'Tempe', 
            'Bawang Merah', 'Bawang Putih', 'Cabai', 'Sosis', 'Bakso',
            'Kecap Manis', 'Saus Tiram', 'Sayur Kol', 'Bayam', 'Kangkung'
        ];

        return view('recipes.trial', compact('commonIngredients'));
    }

    /**
     * Generate a trial recipe using Gemini AI for guests.
     */
    public function generateTrial(Request $request, GeminiService $gemini)
    {
        set_time_limit(120);

        if (Auth::check()) {
            return redirect()->route('recipes.generator');
        }

        // Check if trial has already been used in this session
        if (session('guest_trial_count', 0) >= 3) {
            return redirect()->route('recipes.trial')
                ->with('error', 'Batas uji coba gratis Anda (3 kali) telah tercapai! Silakan daftarkan akun gratis untuk membuat resep AI tanpa batas.');
        }

        $request->validate([
            'ingredients' => ['required', 'array', 'min:1'],
            'cooking_tool' => ['required', 'string'],
            'preferences' => ['nullable', 'string', 'max:100'],
        ]);

        $ingredients = $request->input('ingredients');
        $cookingTool = $request->input('cooking_tool');
        $preferences = $request->input('preferences');

        // Call Gemini Service
        $recipeData = $gemini->generateRecipe($ingredients, $cookingTool, $preferences);

        if (!$recipeData) {
            return back()->with('error', 'Gagal menghasilkan resep dari AI. Silakan coba sesaat lagi dengan bahan yang berbeda.')->withInput();
        }

        // Save generated recipe temporarily in session for trial
        session(['pending_trial_recipe' => [
            'title' => $recipeData['title'],
            'description' => $recipeData['description'],
            'ingredients' => $recipeData['ingredients'],
            'steps' => $recipeData['steps'],
            'estimated_cost' => $recipeData['estimated_cost'] ?? 0,
            'cooking_time' => $recipeData['cooking_time'] ?? 0,
            'cooking_tool' => $recipeData['cooking_tool'] ?? $cookingTool,
            'nutritional_info' => $recipeData['nutritional_info'] ?? null,
        ]]);

        // Increment trial count
        session(['guest_trial_count' => session('guest_trial_count', 0) + 1]);

        return redirect()->route('recipes.trial.preview');
    }

    /**
     * Preview the trial generated AI recipe.
     */
    public function previewTrialGenerator()
    {
        if (Auth::check()) {
            return redirect()->route('recipes.generator');
        }

        $recipe = session('pending_trial_recipe');

        if (!$recipe) {
            return redirect()->route('recipes.trial')
                ->with('error', 'Tidak ada resep trial yang sedang ditinjau.');
        }

        return view('recipes.trial-preview', compact('recipe'));
    }

    /**
     * Display the specified recipe.
     */
    public function show(Recipe $recipe)
    {
        if (!$recipe->is_public) {
            if (!Auth::check() || Auth::id() !== $recipe->user_id) {
                abort(403, 'Resep ini bersifat privat.');
            }
        }

        $isSaved = false;
        if (Auth::check()) {
            $isSaved = SavedRecipe::where('user_id', Auth::id())
                ->where('recipe_id', $recipe->recipe_id)
                ->exists();
        }

        return view('recipes.show', compact('recipe', 'isSaved'));
    }

    /**
     * Bookmark / Favorite a recipe.
     */
    public function saveFavorite(Recipe $recipe)
    {
        SavedRecipe::firstOrCreate([
            'user_id' => Auth::id(),
            'recipe_id' => $recipe->recipe_id
        ]);

        return back()->with('success', 'Resep berhasil ditambahkan ke Favorit Anda.');
    }

    /**
     * Remove from Bookmark / Favorite.
     */
    public function removeFavorite(Recipe $recipe)
    {
        SavedRecipe::where('user_id', Auth::id())
            ->where('recipe_id', $recipe->recipe_id)
            ->delete();

        return back()->with('success', 'Resep dihapus dari Favorit Anda.');
    }

    /**
     * Display listing of favorited recipes.
     */
    public function favorites()
    {
        $savedRecipes = Auth::user()->savedRecipes()->latest()->paginate(9);
        return view('saved-recipes.index', compact('savedRecipes'));
    }

    /**
     * Display listing of recipes created by the authenticated user.
     */
    public function myRecipes()
    {
        $recipes = Auth::user()->recipes()->latest()->paginate(9);
        return view('recipes.my-recipes', compact('recipes'));
    }

    /**
     * Show the form for editing the specified recipe.
     */
    public function edit(Recipe $recipe)
    {
        if ($recipe->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah resep ini.');
        }

        return view('recipes.edit', compact('recipe'));
    }

    /**
     * Update the specified recipe in database.
     */
    public function update(Request $request, Recipe $recipe)
    {
        if ($recipe->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah resep ini.');
        }

        $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'cooking_tool' => ['required', 'string', 'max:50'],
            'cooking_time' => ['required', 'integer', 'min:1'],
            'estimated_cost' => ['required', 'integer', 'min:0'],
            'ingredients' => ['required', 'string'],
            'steps' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $ingredients = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $request->input('ingredients'))))));
        $steps = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $request->input('steps'))))));

        if (count($ingredients) === 0) {
            return back()->withErrors(['ingredients' => 'Bahan-bahan tidak boleh kosong.'])->withInput();
        }

        if (count($steps) === 0) {
            return back()->withErrors(['steps' => 'Langkah-langkah tidak boleh kosong.'])->withInput();
        }

        $imageUrl = $recipe->image_url;
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($recipe->image_url && file_exists(public_path(str_replace('/uploads/recipes/', 'uploads/recipes/', $recipe->image_url)))) {
                @unlink(public_path(str_replace('/uploads/recipes/', 'uploads/recipes/', $recipe->image_url)));
            }
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/recipes'), $filename);
            $imageUrl = '/uploads/recipes/' . $filename;
        }

        $recipe->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'ingredients' => $ingredients,
            'steps' => $steps,
            'cooking_tool' => $request->input('cooking_tool'),
            'cooking_time' => $request->input('cooking_time'),
            'estimated_cost' => $request->input('estimated_cost'),
            'image_url' => $imageUrl,
            'is_public' => $request->boolean('is_public'),
        ]);

        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Resep berhasil diperbarui!');
    }

    /**
     * Remove the specified recipe from database.
     */
    public function destroy(Recipe $recipe)
    {
        if ($recipe->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus resep ini.');
        }

        // Delete image if it exists
        if ($recipe->image_url && file_exists(public_path(str_replace('/uploads/recipes/', 'uploads/recipes/', $recipe->image_url)))) {
            @unlink(public_path(str_replace('/uploads/recipes/', 'uploads/recipes/', $recipe->image_url)));
        }

        $recipe->delete();

        return redirect()->route('recipes.my-recipes')
            ->with('success', 'Resep berhasil dihapus!');
    }
}
