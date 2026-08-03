<?php

use App\Models\User;
use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('welcome page is accessible by guest', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
});

test('guest is redirected to login when accessing recipes catalog', function () {
    $response = $this->get('/recipes');
    $response->assertRedirect('/login');
});

test('guest can access public recipe details without login', function () {
    $recipe = Recipe::create([
        'title' => 'Nasi Goreng Kosan',
        'description' => 'Resep nasi goreng sederhana ala anak kosan.',
        'ingredients' => ['Nasi', 'Telur', 'Bawang'],
        'steps' => ['Tumis bawang', 'Masukkan telur', 'Masukkan nasi'],
        'cooking_time' => 10,
        'estimated_cost' => 8000,
        'cooking_tool' => 'Wajan',
        'is_public' => true,
    ]);

    $response = $this->get("/recipes/{$recipe->id}");
    $response->assertStatus(200);
    $response->assertSee('Nasi Goreng Kosan');
    $response->assertSee('Ingin Menjelajahi Lebih Banyak Resep?'); // CTA banner
});

test('guest cannot access private recipe details', function () {
    $recipe = Recipe::create([
        'title' => 'Nasi Goreng Rahasia',
        'description' => 'Resep nasi goreng rahasia.',
        'ingredients' => ['Nasi', 'Bumbu Rahasia'],
        'steps' => ['Campur semua'],
        'cooking_time' => 10,
        'estimated_cost' => 8000,
        'cooking_tool' => 'Wajan',
        'is_public' => false,
    ]);

    $response = $this->get("/recipes/{$recipe->id}");
    $response->assertStatus(403);
});

test('guest is redirected to login when accessing AI recipe generator', function () {
    $response = $this->get('/generator');
    $response->assertRedirect('/login');
});

test('guest is redirected to login when accessing meal planner', function () {
    $response = $this->get('/meal-planner');
    $response->assertRedirect('/login');
});

test('guest is redirected to login when accessing saved recipes', function () {
    $response = $this->get('/favorites');
    $response->assertRedirect('/login');
});

test('authenticated user can access recipes catalog', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/recipes');
    $response->assertStatus(200);
});

test('guest cannot access recipe creation form', function () {
    $response = $this->get('/recipes/create');
    $response->assertRedirect('/login');
});

test('guest cannot store custom recipe', function () {
    $response = $this->post('/recipes', [
        'title' => 'Nasi Goreng Gila',
        'description' => 'Pedas mantap',
        'cooking_tool' => 'Wajan',
        'cooking_time' => 15,
        'estimated_cost' => 12000,
        'ingredients' => "Nasi\nTelur\nKecap",
        'steps' => "Goreng nasi\nSajikan",
    ]);
    $response->assertRedirect('/login');
});

test('authenticated user can access recipe creation form', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/recipes/create');
    $response->assertStatus(200);
});

test('authenticated user can store custom recipe', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/recipes', [
        'title' => 'Nasi Goreng Gila',
        'description' => 'Pedas mantap',
        'cooking_tool' => 'Wajan',
        'cooking_time' => 15,
        'estimated_cost' => 12000,
        'ingredients' => "Nasi\nTelur\nKecap",
        'steps' => "Goreng nasi\nSajikan",
    ]);

    $recipe = Recipe::where('title', 'Nasi Goreng Gila')->first();
    expect($recipe)->not->toBeNull();
    expect($recipe->is_ai_generated)->toBeFalse();
    expect($recipe->user_id)->toBe($user->id);

    $response->assertRedirect(route('recipes.show', $recipe));
});

test('recipe store validation fails on empty input', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/recipes', []);
    $response->assertSessionHasErrors(['title', 'cooking_tool', 'cooking_time', 'estimated_cost', 'ingredients', 'steps']);
});

test('authenticated user can store custom recipe with image', function () {
    $user = User::factory()->create();
    $image = Illuminate\Http\UploadedFile::fake()->create('recipe.jpg', 100, 'image/jpeg');

    $response = $this->actingAs($user)->post('/recipes', [
        'title' => 'Sate Taichan Kos',
        'description' => 'Sate taichan simpel',
        'cooking_tool' => 'Wajan',
        'cooking_time' => 20,
        'estimated_cost' => 18000,
        'ingredients' => "Ayam\nJeruk Nipis\nCabai",
        'steps' => "Tusuk sate\nPanggang\nSajikan",
        'image' => $image,
    ]);

    $recipe = Recipe::where('title', 'Sate Taichan Kos')->first();
    expect($recipe)->not->toBeNull();
    expect($recipe->image_url)->not->toBeNull();
    expect($recipe->image_url)->toStartWith('/uploads/recipes/');

    // Check file exists in public/uploads/recipes/
    $filename = basename($recipe->image_url);
    $filePath = public_path('uploads/recipes/' . $filename);
    expect(file_exists($filePath))->toBeTrue();

    // Cleanup
    if (file_exists($filePath)) {
        unlink($filePath);
    }
});

test('user is rate limited after 10 recipe generations in an hour', function () {
    $user = User::factory()->create();

    $this->mock(App\Services\GeminiService::class, function ($mock) {
        $mock->shouldReceive('generateRecipe')->andReturn([
            'title' => 'Test Recipe',
            'description' => 'Test Desc',
            'ingredients' => ['Bahan'],
            'steps' => ['Langkah'],
            'cooking_tool' => 'Wajan',
            'estimated_cost' => 10000,
            'cooking_time' => 10,
            'nutritional_info' => ['calories' => '300 kcal', 'protein' => '10g', 'carbs' => '30g', 'fat' => '5g']
        ]);
    });

    for ($i = 0; $i < 10; $i++) {
        $response = $this->actingAs($user)->post('/generator', [
            'ingredients' => ['Telur'],
            'cooking_tool' => 'Wajan',
        ]);
        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
    }

    $response = $this->actingAs($user)->post('/generator', [
        'ingredients' => ['Telur'],
        'cooking_tool' => 'Wajan',
    ]);
    
    $response->assertRedirect();
    $response->assertSessionHas('error', 'Batas maksimal pembuatan resep AI adalah 10 kali per jam untuk menghindari penimbunan database.');
});

test('private recipes are hidden from public catalog', function () {
    $user = User::factory()->create();
    $owner = User::factory()->create();

    $publicRecipe = Recipe::create([
        'title' => 'Resep Publik',
        'description' => 'Bisa dilihat semua orang.',
        'ingredients' => ['Bahan A'],
        'steps' => ['Langkah A'],
        'cooking_time' => 10,
        'estimated_cost' => 5000,
        'cooking_tool' => 'Wajan',
        'is_public' => true,
        'user_id' => $owner->id,
    ]);

    $privateRecipe = Recipe::create([
        'title' => 'Resep Privat',
        'description' => 'Hanya untuk saya.',
        'ingredients' => ['Bahan B'],
        'steps' => ['Langkah B'],
        'cooking_time' => 10,
        'estimated_cost' => 5000,
        'cooking_tool' => 'Wajan',
        'is_public' => false,
        'user_id' => $owner->id,
    ]);

    $response = $this->actingAs($user)->get('/recipes');
    $response->assertStatus(200);
    $response->assertSee('Resep Publik');
    $response->assertDontSee('Resep Privat');
});

test('private recipes are visible on the owners my-recipes page', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $privateRecipe = Recipe::create([
        'title' => 'Resep Privat Ku',
        'description' => 'Hanya untuk saya.',
        'ingredients' => ['Bahan B'],
        'steps' => ['Langkah B'],
        'cooking_time' => 10,
        'estimated_cost' => 5000,
        'cooking_tool' => 'Wajan',
        'is_public' => false,
        'user_id' => $owner->id,
    ]);

    // Check owner sees it
    $response = $this->actingAs($owner)->get('/my-recipes');
    $response->assertStatus(200);
    $response->assertSee('Resep Privat Ku');

    // Check another user does not see it
    $response2 = $this->actingAs($otherUser)->get('/my-recipes');
    $response2->assertStatus(200);
    $response2->assertDontSee('Resep Privat Ku');
});

test('non owners cannot edit or delete other users recipes', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $recipe = Recipe::create([
        'title' => 'Resep Owner',
        'description' => 'Milik owner.',
        'ingredients' => ['Bahan B'],
        'steps' => ['Langkah B'],
        'cooking_time' => 10,
        'estimated_cost' => 5000,
        'cooking_tool' => 'Wajan',
        'is_public' => true,
        'user_id' => $owner->id,
    ]);

    // Try edit form
    $response = $this->actingAs($otherUser)->get("/recipes/{$recipe->id}/edit");
    $response->assertStatus(403);

    // Try update
    $response = $this->actingAs($otherUser)->put("/recipes/{$recipe->id}", [
        'title' => 'Ubah Paksa',
        'cooking_tool' => 'Wajan',
        'cooking_time' => 10,
        'estimated_cost' => 5000,
        'ingredients' => "Bahan\nBahan2",
        'steps' => "Langkah\nLangkah2",
    ]);
    $response->assertStatus(403);

    // Try delete
    $response = $this->actingAs($otherUser)->delete("/recipes/{$recipe->id}");
    $response->assertStatus(403);
});

test('owner can access edit update and delete their own recipe', function () {
    $owner = User::factory()->create();

    $recipe = Recipe::create([
        'title' => 'Resep Lama',
        'description' => 'Deskripsi lama.',
        'ingredients' => ['Bahan A'],
        'steps' => ['Langkah A'],
        'cooking_time' => 10,
        'estimated_cost' => 5000,
        'cooking_tool' => 'Wajan',
        'is_public' => true,
        'user_id' => $owner->id,
    ]);

    // Access edit page
    $response = $this->actingAs($owner)->get("/recipes/{$recipe->id}/edit");
    $response->assertStatus(200);
    $response->assertSee('Resep Lama');

    // Update
    $response = $this->actingAs($owner)->put("/recipes/{$recipe->id}", [
        'title' => 'Resep Baru',
        'description' => 'Deskripsi baru.',
        'cooking_tool' => 'Rice Cooker',
        'cooking_time' => 15,
        'estimated_cost' => 10000,
        'ingredients' => "Bahan Baru 1\nBahan Baru 2",
        'steps' => "Langkah Baru 1\nLangkah Baru 2",
        'is_public' => '1',
    ]);
    $response->assertRedirect(route('recipes.show', $recipe));
    
    $recipe->refresh();
    expect($recipe->title)->toBe('Resep Baru');
    expect($recipe->cooking_tool)->toBe('Rice Cooker');

    // Delete
    $response = $this->actingAs($owner)->delete("/recipes/{$recipe->id}");
    $response->assertRedirect(route('recipes.my-recipes'));
    expect(Recipe::find($recipe->id))->toBeNull();
});

test('registration redirects to login page without auto logging in', function () {
    $response = $this->post('/register', [
        'name' => 'John Doe',
        'email' => 'john.doe.new@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('success', 'Akun berhasil dibuat! Silakan masuk dengan akun Anda.');
    $this->assertGuest();
});

test('successful login redirects to welcome page', function () {
    $user = User::factory()->create([
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('welcome'));
    $this->assertAuthenticatedAs($user);
});

test('authenticated user can view meal planner and history', function () {
    $user = User::factory()->create();

    $plan1 = App\Models\MealPlan::create([
        'user_id' => $user->id,
        'weekly_budget' => 100000,
        'start_date' => now()->subDays(1),
        'plan_data' => ['weekly_budget' => 100000, 'days' => [], 'shopping_list' => [], 'tips' => []]
    ]);

    $plan2 = App\Models\MealPlan::create([
        'user_id' => $user->id,
        'weekly_budget' => 150000,
        'start_date' => now(),
        'plan_data' => ['weekly_budget' => 150000, 'days' => [], 'shopping_list' => [], 'tips' => []]
    ]);

    // Main page should default to latest (plan2)
    $response = $this->actingAs($user)->get('/meal-planner');
    $response->assertStatus(200);
    $response->assertSee('150.000');
    $response->assertSee('100.000'); // Check history list has plan1 too

    // Load plan1 explicitly
    $response = $this->actingAs($user)->get("/meal-planner?id={$plan1->id}");
    $response->assertStatus(200);
    $response->assertSee('100.000');
});

test('owner can delete their own meal plans and others are blocked', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $plan = App\Models\MealPlan::create([
        'user_id' => $owner->id,
        'weekly_budget' => 100000,
        'start_date' => now(),
        'plan_data' => ['weekly_budget' => 100000, 'days' => [], 'shopping_list' => [], 'tips' => []]
    ]);

    // Try delete as other user
    $response = $this->actingAs($otherUser)->delete("/meal-planner/{$plan->id}");
    $response->assertStatus(403);

    // Try delete as owner
    $response = $this->actingAs($owner)->delete("/meal-planner/{$plan->id}");
    $response->assertRedirect(route('meal-planner.index'));
    expect(App\Models\MealPlan::find($plan->id))->toBeNull();
});

test('forgot password page is accessible by guest', function () {
    $response = $this->get('/forgot-password');
    $response->assertStatus(200);
});

test('submitting forgot password with non-existing email fails validation', function () {
    $response = $this->post('/forgot-password', [
        'email' => 'invalid.email@example.com',
    ]);

    $response->assertSessionHasErrors(['email']);
});

test('submitting forgot password with valid email stores token and redirects back', function () {
    $user = User::factory()->create([
        'email' => 'test.reset@example.com',
    ]);

    $response = $this->post('/forgot-password', [
        'email' => 'test.reset@example.com',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Tautan reset password telah berhasil dikirim ke email Anda.');
    $response->assertSessionHas('demo_reset_link');

    $this->assertDatabaseHas('password_reset_tokens', [
        'email' => 'test.reset@example.com',
    ]);
});

test('reset password page is accessible by guest with token', function () {
    $response = $this->get('/reset-password/sample-token?email=test.reset@example.com');
    $response->assertStatus(200);
});

test('reset password with valid token and email updates password', function () {
    $user = User::factory()->create([
        'email' => 'test.success@example.com',
        'password' => Hash::make('oldpassword'),
    ]);

    $rawToken = 'my-secret-reset-token';
    DB::table('password_reset_tokens')->insert([
        'email' => 'test.success@example.com',
        'token' => Hash::make($rawToken),
        'created_at' => now(),
    ]);

    $response = $this->post('/reset-password', [
        'token' => $rawToken,
        'email' => 'test.success@example.com',
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('success', 'Password Anda berhasil diperbarui! Silakan masuk dengan password baru Anda.');

    $user->refresh();
    expect(Hash::check('newpassword123', $user->password))->toBeTrue();
    $this->assertDatabaseMissing('password_reset_tokens', [
        'email' => 'test.success@example.com',
    ]);
});

test('recipe generator does not save immediately and redirects to preview with session', function () {
    $user = User::factory()->create();

    $this->mock(App\Services\GeminiService::class, function ($mock) {
        $mock->shouldReceive('generateRecipe')->andReturn([
            'title' => 'Nasi Goreng AI',
            'description' => 'Resep nasi goreng AI.',
            'ingredients' => ['Nasi', 'Telur'],
            'steps' => ['Langkah 1', 'Langkah 2'],
            'cooking_tool' => 'Wajan',
            'estimated_cost' => 10000,
            'cooking_time' => 10,
            'nutritional_info' => ['calories' => '300 kcal', 'protein' => '10g', 'carbs' => '30g', 'fat' => '5g']
        ]);
    });

    $response = $this->actingAs($user)->post('/generator', [
        'ingredients' => ['Nasi', 'Telur'],
        'cooking_tool' => 'Wajan',
    ]);

    $response->assertRedirect(route('recipes.generator.preview'));
    $response->assertSessionHas('pending_ai_recipe');
    
    // Check that database does NOT have the recipe yet
    $this->assertDatabaseMissing('recipes', [
        'title' => 'Nasi Goreng AI',
    ]);
});

test('preview page redirects to generator if no session data is present', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/generator/preview');
    $response->assertRedirect(route('recipes.generator'));
    $response->assertSessionHas('error', 'Tidak ada resep AI yang sedang ditinjau. Silakan isi kulkas Anda terlebih dahulu.');
});

test('preview page displays the recipe data if session exists', function () {
    $user = User::factory()->create();

    $recipeData = [
        'title' => 'Tahu Bacem AI',
        'description' => 'Enak dan gurih.',
        'ingredients' => ['Tahu', 'Bawang'],
        'steps' => ['Langkah A', 'Langkah B'],
        'cooking_tool' => 'Panci',
        'estimated_cost' => 6000,
        'cooking_time' => 20,
        'nutritional_info' => ['calories' => '150 kcal', 'protein' => '8g', 'carbs' => '12g', 'fat' => '4g']
    ];

    $response = $this->actingAs($user)
        ->withSession(['pending_ai_recipe' => $recipeData])
        ->get('/generator/preview');

    $response->assertStatus(200);
    $response->assertSee('Tahu Bacem AI');
    $response->assertSee('Enak dan gurih');
    $response->assertSee('Tahu');
    $response->assertSee('Bawang');
    $response->assertSee('Langkah A');
});

test('saving generated recipe from preview as public stores to database and clears session', function () {
    $user = User::factory()->create();

    $recipeData = [
        'title' => 'Tempe Goreng AI Public',
        'description' => 'Crispy abis.',
        'ingredients' => ['Tempe', 'Minyak'],
        'steps' => ['Goreng tempe'],
        'cooking_tool' => 'Wajan',
        'estimated_cost' => 5000,
        'cooking_time' => 8,
        'nutritional_info' => ['calories' => '200 kcal', 'protein' => '12g', 'carbs' => '10g', 'fat' => '6g']
    ];

    $response = $this->actingAs($user)
        ->withSession(['pending_ai_recipe' => $recipeData])
        ->post('/generator/save', [
            'is_public' => '1',
        ]);

    $recipe = Recipe::where('title', 'Tempe Goreng AI Public')->first();
    expect($recipe)->not->toBeNull();
    expect($recipe->is_public)->toBeTrue();
    expect($recipe->is_ai_generated)->toBeTrue();
    expect($recipe->user_id)->toBe($user->id);

    $response->assertRedirect(route('recipes.show', $recipe));
    $response->assertSessionMissing('pending_ai_recipe');
});

test('saving generated recipe from preview as private (omitting checkbox) stores to database as private', function () {
    $user = User::factory()->create();

    $recipeData = [
        'title' => 'Tempe Goreng AI Private',
        'description' => 'Crispy abis.',
        'ingredients' => ['Tempe', 'Minyak'],
        'steps' => ['Goreng tempe'],
        'cooking_tool' => 'Wajan',
        'estimated_cost' => 5000,
        'cooking_time' => 8,
        'nutritional_info' => ['calories' => '200 kcal', 'protein' => '12g', 'carbs' => '10g', 'fat' => '6g']
    ];

    $response = $this->actingAs($user)
        ->withSession(['pending_ai_recipe' => $recipeData])
        ->post('/generator/save', []); // Empty request payload mimics unchecked checkbox in browser

    $recipe = Recipe::where('title', 'Tempe Goreng AI Private')->first();
    expect($recipe)->not->toBeNull();
    expect($recipe->is_public)->toBeFalse();
    expect($recipe->is_ai_generated)->toBeTrue();
    expect($recipe->user_id)->toBe($user->id);

    $response->assertRedirect(route('recipes.show', $recipe));
    $response->assertSessionMissing('pending_ai_recipe');
});

test('cancelling generated recipe from preview clears session and does not save to database', function () {
    $user = User::factory()->create();

    $recipeData = [
        'title' => 'Mie Rebus Gila AI',
        'description' => 'Pedas banget.',
        'ingredients' => ['Mie', 'Cabai'],
        'steps' => ['Rebus mie'],
        'cooking_tool' => 'Panci',
        'estimated_cost' => 5000,
        'cooking_time' => 5,
        'nutritional_info' => null
    ];

    $response = $this->actingAs($user)
        ->withSession(['pending_ai_recipe' => $recipeData])
        ->post('/generator/cancel');

    $response->assertRedirect(route('recipes.generator'));
    $response->assertSessionMissing('pending_ai_recipe');

    $this->assertDatabaseMissing('recipes', [
        'title' => 'Mie Rebus Gila AI',
    ]);
});

test('guest can access trial generator page', function () {
    $response = $this->get('/trial');
    $response->assertStatus(200);
    $response->assertSee('Coba AI SekosWeb');
});

test('guest can generate trial recipe successfully', function () {
    $this->mock(App\Services\GeminiService::class, function ($mock) {
        $mock->shouldReceive('generateRecipe')->andReturn([
            'title' => 'Resep Trial AI',
            'description' => 'Resep uji coba mode tamu.',
            'ingredients' => ['Telur', 'Mie Instan'],
            'steps' => ['Rebus mie', 'Masukkan telur'],
            'cooking_tool' => 'Panci',
            'estimated_cost' => 6000,
            'cooking_time' => 5,
            'nutritional_info' => ['calories' => '350 kcal', 'protein' => '12g', 'carbs' => '40g', 'fat' => '8g']
        ]);
    });

    $response = $this->post('/trial', [
        'ingredients' => ['Telur', 'Mie Instan'],
        'cooking_tool' => 'Panci',
    ]);

    $response->assertRedirect(route('recipes.trial.preview'));
    $response->assertSessionHas('pending_trial_recipe');
    $response->assertSessionHas('guest_trial_count', 1);
});

test('guest is blocked from generating a fourth trial recipe', function () {
    $response = $this->withSession(['guest_trial_count' => 3])
        ->post('/trial', [
            'ingredients' => ['Telur'],
            'cooking_tool' => 'Wajan',
        ]);

    $response->assertRedirect(route('recipes.trial'));
    $response->assertSessionHas('error', 'Batas uji coba gratis Anda (3 kali) telah tercapai! Silakan daftarkan akun gratis untuk membuat resep AI tanpa batas.');
});

test('trial recipe is automatically saved to database after successful login', function () {
    $user = User::factory()->create([
        'password' => bcrypt('password123'),
    ]);

    $trialRecipeData = [
        'title' => 'Resep Trial Yang Tersimpan',
        'description' => 'Resep trial sukses.',
        'ingredients' => ['Nasi', 'Telur'],
        'steps' => ['Campur semua'],
        'cooking_tool' => 'Wajan',
        'estimated_cost' => 5000,
        'cooking_time' => 10,
        'nutritional_info' => null
    ];

    $response = $this->withSession(['pending_trial_recipe' => $trialRecipeData])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

    $recipe = Recipe::where('title', 'Resep Trial Yang Tersimpan')->first();
    expect($recipe)->not->toBeNull();
    expect($recipe->user_id)->toBe($user->id);
    expect($recipe->is_ai_generated)->toBeTrue();

    $response->assertRedirect(route('recipes.show', $recipe));
    $response->assertSessionMissing('pending_trial_recipe');
});



