<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $wantsAdmin = $request->input('login_as') === 'admin';

        if ($wantsAdmin !== $request->user()->isAdmin()) {
            Auth::guard('web')->logout();

            return back()
                ->withErrors(['email' => $wantsAdmin
                    ? 'This account is not an admin account.'
                    : 'Admin accounts must log in with the Admin option.'])
                ->onlyInput('email', 'login_as');
        }

        $request->session()->regenerate();

        return $wantsAdmin
            ? redirect()->route('admin.dashboard')
            : redirect()->intended(route('home'));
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