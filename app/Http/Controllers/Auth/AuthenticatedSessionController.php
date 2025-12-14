<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        Log::info('Login page accessed', [
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
{
    Log::info('Login attempt initiated', [
        'email' => $request->email,
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
        'remember' => $request->boolean('remember'),
    ]);

    try {
        $request->authenticate();

        $request->session()->regenerate();

        // Add this line to show welcome message once after login
        session()->flash('show_welcome', true);

        Log::info('Login successful', [
            'user_id' => auth()->id(),
            'email' => auth()->user()->email,
            'role' => auth()->user()->role,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->intended(route('dashboard', absolute: false));

    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::warning('Login failed - Invalid credentials', [
            'email' => $request->email,
            'ip_address' => $request->ip(),
        ]);
        throw $e;
    }
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $userId = auth()->id();
        $userEmail = auth()->user()->email ?? 'N/A';

        Log::info('Logout initiated', [
            'user_id' => $userId,
            'email' => $userEmail,
            'ip_address' => $request->ip(),
        ]);

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        Log::info('Logout successful', [
            'user_id' => $userId,
            'email' => $userEmail,
            'ip_address' => $request->ip(),
        ]);

        return redirect('/');
    }
}