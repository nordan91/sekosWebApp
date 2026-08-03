<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('welcome');
        }
        return view('auth.login');
    }

    /**
     * Handle the login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Simpan data trial dari session sebelum diregenerasi
            $pendingTrial = $request->session()->get('pending_trial_recipe');

            $request->session()->regenerate();

            if ($pendingTrial) {
                $recipe = \App\Models\Recipe::create([
                    'title' => $pendingTrial['title'],
                    'description' => $pendingTrial['description'],
                    'ingredients' => $pendingTrial['ingredients'],
                    'steps' => $pendingTrial['steps'],
                    'estimated_cost' => $pendingTrial['estimated_cost'] ?? 0,
                    'cooking_time' => $pendingTrial['cooking_time'] ?? 0,
                    'cooking_tool' => $pendingTrial['cooking_tool'],
                    'nutritional_info' => $pendingTrial['nutritional_info'] ?? null,
                    'is_ai_generated' => true,
                    'is_public' => false,
                    'user_id' => Auth::id()
                ]);

                $request->session()->forget('pending_trial_recipe');

                return redirect()->route('recipes.show', $recipe)
                    ->with('success', 'Selamat datang! Resep uji coba AI Anda telah berhasil disimpan ke daftar Resep Saya.');
            }

            return redirect()->intended(route('welcome'))
                ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Show the registration form.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('welcome');
        }
        return view('auth.register');
    }

    /**
     * Handle the registration request.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Do not auto-login, redirect to login page instead
        return redirect()->route('login')
            ->with('success', 'Akun berhasil dibuat! Silakan masuk dengan akun Anda.');
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome')
            ->with('success', 'Anda telah berhasil keluar.');
    }

    /**
     * Show the forgot password request form.
     */
    public function showForgotPassword()
    {
        if (Auth::check()) {
            return redirect()->route('welcome');
        }
        return view('auth.forgot-password');
    }

    /**
     * Send password reset link to user.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'Email tidak terdaftar di sistem kami.'
        ]);

        $token = Str::random(60);

        // Store/update token in password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $request->email]);

        // Send email (written to storage/logs/laravel.log because of log mailer config)
        try {
            Mail::raw("Halo,\n\nAnda menerima email ini karena kami menerima permintaan reset password untuk akun Anda.\n\nSilakan klik tautan berikut untuk mereset password:\n" . $resetUrl . "\n\nTautan ini akan kedaluwarsa dalam waktu 60 menit.\n\nJika Anda tidak meminta reset password, abaikan email ini.\n\nSalam,\nsekosWeb", function ($message) use ($request) {
                $message->to($request->email)->subject("Permintaan Reset Password - sekosWeb");
            });
        } catch (\Exception $e) {
            // Log warning but continue so demo mode works even if mailer fails
            \Illuminate\Support\Facades\Log::warning("Gagal mengirim email reset: " . $e->getMessage());
        }

        // Check if environment is local or testing to flash the demo link
        $redirect = back()->with('success', 'Tautan reset password telah berhasil dikirim ke email Anda.');
        
        if (in_array(config('app.env'), ['local', 'testing']) || in_array(env('APP_ENV'), ['local', 'testing'])) {
            $redirect->with('demo_reset_link', $resetUrl);
        }

        return $redirect;
    }

    /**
     * Show the reset password form.
     */
    public function showResetPassword(Request $request, $token)
    {
        if (Auth::check()) {
            return redirect()->route('welcome');
        }
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email')
        ]);
    }

    /**
     * Handle the reset password request.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record) {
            return back()->withErrors(['email' => 'Permintaan reset password tidak valid.'])->withInput();
        }

        // Check if token matches
        if (!Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Token reset password tidak valid.'])->withInput();
        }

        // Check expiration (60 minutes)
        $createdAt = \Carbon\Carbon::parse($record->created_at);
        if ($createdAt->addMinutes(60)->isPast()) {
            // Delete expired token
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Tautan reset password sudah kedaluwarsa.'])->withInput();
        }

        // Update user password
        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Delete used token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')
            ->with('success', 'Password Anda berhasil diperbarui! Silakan masuk dengan password baru Anda.');
    }
}
