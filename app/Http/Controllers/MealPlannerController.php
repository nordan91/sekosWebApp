<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MealPlannerController extends Controller
{
    /**
     * Display the meal planner page with the latest or selected plan.
     */
    public function index(Request $request)
    {
        $allPlans = MealPlan::where('user_id', Auth::id())
            ->latest()
            ->get();

        $selectedId = $request->input('id');
        $latestPlan = null;

        if ($selectedId) {
            $latestPlan = MealPlan::where('user_id', Auth::id())
                ->where('meal_plan_id', $selectedId)
                ->first();
        }

        if (!$latestPlan) {
            $latestPlan = $allPlans->first();
        }

        return view('meal-planner.index', compact('latestPlan', 'allPlans'));
    }

    /**
     * Generate a new meal plan using Gemini AI.
     */
    public function generate(Request $request, GeminiService $gemini)
    {
        set_time_limit(120);

        $request->validate([
            'weekly_budget' => ['required', 'integer', 'min:30000', 'max:500000'],
            'days' => ['required', 'integer', 'min:3', 'max:7'],
        ]);

        $budget = $request->input('weekly_budget');
        $days = $request->input('days');

        // Call Gemini Service
        $planData = $gemini->generateMealPlan($budget, $days);

        if (!$planData) {
            return back()->with('error', 'Gagal merancang rencana makan. Silakan coba naikkan anggaran sedikit atau coba lagi nanti.')->withInput();
        }

        // Save to Database
        MealPlan::create([
            'user_id' => Auth::id(),
            'weekly_budget' => $budget,
            'start_date' => now(),
            'plan_data' => $planData
        ]);

        return redirect()->route('meal-planner.index')
            ->with('success', 'Rencana makan mingguan hemat berhasil dibuat oleh AI!');
    }

    /**
     * Delete the specified meal plan.
     */
    public function destroy(MealPlan $mealPlan)
    {
        if ($mealPlan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus rencana makan ini.');
        }

        $mealPlan->delete();

        return redirect()->route('meal-planner.index')
            ->with('success', 'Rencana makan berhasil dihapus.');
    }
}
