<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        // Redirect if already logged in
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Handle the login request
     */
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        // Attempt to authenticate
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check if user has super admin role
            if ($user && $user->hasRole('super_admin')) {
                $request->session()->regenerate();
                return redirect()->intended(route('dashboard'));
            } else {
                // Logout if not super admin
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Access denied. Super admin privileges required.',
                ]);
            }
        }

        // Authentication failed
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Handle the logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Create a super admin user (for initial setup)
     */
    public function createSuperAdmin()
    {
        // Check if super admin role exists, if not create it
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);

        // Create super admin user
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@mobile.com',
            'password' => Hash::make('admin123'),
        ]);

        // Assign super admin role
        $user->assignRole($superAdminRole);

        return response()->json(['message' => 'Super admin created successfully']);
    }
}
