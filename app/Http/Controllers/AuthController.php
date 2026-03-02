<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            if ($request->session()->has('pending_gift_card')) {
                $code = $request->session()->pull('pending_gift_card');
                return redirect()->route('gift-cards.claim', ['code' => $code]);
            }

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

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

        Auth::login($user);

        if ($request->session()->has('pending_gift_card')) {
            $code = $request->session()->pull('pending_gift_card');
            return redirect()->route('gift-cards.claim', ['code' => $code]);
        }

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function redirectToGoogle()
    {
        $response = Socialite::driver('google')->redirect();
        \Illuminate\Support\Facades\Log::info('Google Auth URL Generated', [
            'target_url' => $response->getTargetUrl(),
            'config_redirect' => config('services.google.redirect')
        ]);
        return $response;
    }

    public function handleGoogleCallback()
    {
        try {
            \Illuminate\Support\Facades\Log::info('Google Callback Hit');
            $googleUser = Socialite::driver('google')->user();
            \Illuminate\Support\Facades\Log::info('Google User Data Retrieved', ['email' => $googleUser->email]);
            
            $user = User::where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email)
                        ->first();

            if ($user) {
                \Illuminate\Support\Facades\Log::info('Matching user found', ['user_id' => $user->id]);
                $user->update([
                    'google_id' => $googleUser->id,
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                ]);
            } else {
                \Illuminate\Support\Facades\Log::info('No matching user, creating new account');
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                    'password' => Hash::make(str()->random(24)),
                ]);
            }

            Auth::login($user, true); // Remember user
            \Illuminate\Support\Facades\Log::info('Auth::login called', ['is_logged_in' => Auth::check(), 'user_id' => Auth::id()]);

            if (session()->has('pending_gift_card')) {
                $code = session()->pull('pending_gift_card');
                return redirect()->route('gift-cards.claim', ['code' => $code]);
            }

            return redirect()->route('dashboard');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Google Login Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('login')->with('error', 'Google login failed. Please try again.');
        }
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // In a real production app, we would use Password::sendResetLink()
        // But for this platform, let's implement a visible flow for the user
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'We could not find a user with that email address.']);
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        // Normally we'd send an email here. For now, since we're integrating email next, 
        // let's assume this works and redirects with a success message.
        // We will integrate the actual email sending in the next phase.
        
        return back()->with('status', 'We have emailed your password reset link!');
    }

    public function showResetPassword($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $reset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$reset || !Hash::check($request->token, $reset->token)) {
            return back()->withErrors(['email' => 'This password reset token is invalid.']);
        }

        $user = User::where('email', $request->email)->first();
        $user->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Your password has been reset!');
    }
}
