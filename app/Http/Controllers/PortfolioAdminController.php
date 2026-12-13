<?php

namespace App\Http\Controllers;

use App\Models\PortfolioSettings;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortfolioAdminController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            abort(403, 'Accès interdit.');
        }

        $adminConfigured = User::query()
            ->where('email', config('portfolio.admin_email'))
            ->where('is_admin', true)
            ->exists();

        return view('admin.login', compact('adminConfigured'));
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:200'],
        ]);

        if (! Auth::attempt($validated)) {
            return back()
                ->withErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.'])
                ->onlyInput('email');
        }

        if (! Auth::user()->isAdmin()) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function dashboard(): View
    {
        $settings = PortfolioSettings::query()->firstOrFail();

        return view('admin.dashboard', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'about_intro' => ['required', 'string', 'max:500'],
            'about_body' => ['required', 'string', 'max:5000'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:40', 'regex:/^\+?[0-9\s().-]+$/'],
            'contact_whatsapp' => ['nullable', 'string', 'max:40', 'regex:/^\+?[0-9\s().-]+$/'],
        ]);

        PortfolioSettings::query()->firstOrFail()->update($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Les informations du portfolio ont été mises à jour.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
