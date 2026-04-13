<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\AdminUser;
use App\Models\Agency;

class AuthController extends Controller
{
    // 🟩 LOGIN VIEW
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // 🟩 LOGIN ACTION
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Identifiants incorrects',
        ]);
    }

    // 🟩 LOGOUT
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    // 🟦 CREATE ADMIN (FORM)
    public function create()
    {
        $admin = Auth::guard('admin')->user();

        if ($admin->role !== 'super_admin') {
            abort(403);
        }

        $agencies = Agency::all();

        return view('admin.create-admin', compact('agencies'));
    }

    // 🟦 STORE ADMIN
    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        if ($admin->role !== 'super_admin') {
            abort(403);
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:admin_users',
            'password' => 'required|min:6',
            'agency_id' => 'required'
        ]);

        AdminUser::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'agency_id' => $request->agency_id,
            'role' => 'admin'
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Administrateur créé avec succès');
    }
}