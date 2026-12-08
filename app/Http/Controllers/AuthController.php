<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->onlyInput('email');
        }

        if ($request->user()->status === 'suspended') {
            Auth::logout();
            return back()->withErrors(['email' => 'Your account is suspended. Contact an administrator.']);
        }

        $request->session()->regenerate();
        return redirect()->intended(route('projects.index'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'title' => ['required', 'string', 'min:2', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $hasRealAdmin = User::where('role', 'admin')->exists();

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'title' => $validated['title'],
            'password' => Hash::make($validated['password']),
            'role' => $hasRealAdmin ? 'member' : 'admin',
            'status' => 'active',
        ]);

        ActivityLog::create([
            'actor_id' => $user->id,
            'action' => 'registered',
            'entity_type' => 'account',
            'entity_title' => $user->name,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('projects.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
