<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (! auth()->user()->is_active) {
            Auth::logout();
            return back()->withErrors(['email' => 'Your account has been disabled.']);
        }

        // If they were redirected here from a protected URL (e.g. they scanned the
        // shared organization QR code while logged out), send them right back to it.
        $fallback = auth()->user()->isAdmin()
            ? route('admin.dashboard')
            : route('scan.kiosk');

        return redirect()->intended($fallback);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Register a brand new organization (company) together with its first admin user.
     * This is how a new company/shop onboards itself, separated by company_id.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'admin_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $company = DB::transaction(function () use ($data) {
            $baseSlug = Str::slug($data['company_name']);
            $slug = $baseSlug;
            $i = 1;
            while (Company::where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$i++;
            }

            $company = Company::create([
                'name' => $data['company_name'],
                'slug' => $slug,
            ]);

            User::create([
                'company_id' => $company->id,
                'name' => $data['admin_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'admin',
            ]);

            return $company;
        });

        Auth::attempt(['email' => $data['email'], 'password' => $data['password']]);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('status', "Organization \"{$company->name}\" created successfully.");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
