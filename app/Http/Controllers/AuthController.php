<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            Auth::guard('admin')->login($admin, $request->remember);
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success', 'Selamat datang, ' . $admin->nama . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }

    // Halaman untuk setup akun pertama kali
    public function showSetup()
    {
        // Kalau sudah ada admin, redirect ke login
        if (Admin::count() > 0) {
            return redirect()->route('login')->with('error', 'Setup sudah dilakukan. Silakan login.');
        }
        return view('auth.setup');
    }

    public function setup(Request $request)
    {
        if (Admin::count() > 0) {
            return redirect()->route('login')->with('error', 'Setup sudah dilakukan.');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $admin = Admin::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'owner',
        ]);

        Auth::guard('admin')->login($admin);
        return redirect()->route('dashboard')->with('success', 'Akun owner berhasil dibuat! Selamat datang, ' . $admin->nama);
    }

    // Kelola akun admin (hanya owner)
    public function manageUsers()
    {
        $admins = Admin::latest()->get();
        return view('auth.manage', compact('admins'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6',
            'role' => 'required|in:owner,admin',
        ]);

        Admin::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users')->with('success', 'Akun admin berhasil ditambahkan.');
    }

    public function deleteUser(Admin $admin)
    {
        if ($admin->id === Auth::guard('admin')->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $admin->delete();
        return redirect()->route('admin.users')->with('success', 'Akun berhasil dihapus.');
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $admin = Auth::guard('admin')->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        $admin->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}