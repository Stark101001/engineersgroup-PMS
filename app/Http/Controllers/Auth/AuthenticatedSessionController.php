<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        \Illuminate\Support\Facades\Log::info('Login Attempt:', $request->only('email'));
        
        $request->authenticate();
        
        \Illuminate\Support\Facades\Log::info('User Authenticated:', ['id' => Auth::id()]);

        $request->session()->regenerate();

        $user = $request->user();
        $role = $user->role;

        \Illuminate\Support\Facades\Log::info('Login Redirect:', ['role' => $role]);

        $route = match($role) {
            'admin' => 'dashboard',
            'supervisor' => 'qc.pending',
            'despatch_manager' => 'despatch.index',
            'gate_security' => 'gate.index',
            'store_manager' => 'stock.index',
            default => 'dashboard',
        };

        return redirect()->intended(route($route, absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
