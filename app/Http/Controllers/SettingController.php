<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $admins   = Admin::latest()->get();
        $settings = Setting::all()->pluck('value', 'key_name');
        return view('setting.index', compact('admins', 'settings'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . Auth::guard('admin')->id(),
        ]);
        Auth::guard('admin')->user()->update([
            'nama'  => $request->nama,
            'email' => $request->email,
        ]);
        return redirect()->route('setting.index')->with('success', 'Profil berhasil diupdate');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ]);
        $admin = Auth::guard('admin')->user();
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }
        $admin->update(['password' => Hash::make($request->password)]);
        return redirect()->route('setting.index')->with('success', 'Password berhasil diubah');
    }

    public function updateSistem(Request $request)
    {
        Setting::set('target_omzet_bulanan', str_replace('.', '', $request->target_omzet_bulanan ?? 0));
        Setting::set('nama_perusahaan',      $request->nama_perusahaan ?? 'Trisaka Aircond');
        Setting::set('alamat',               $request->alamat ?? 'Yogyakarta');
        Setting::set('no_wa',                $request->no_wa ?? '6282124223959');
        return redirect()->route('setting.index')->with('success', 'Pengaturan sistem berhasil disimpan');
    }

    public function addAdmin(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string',
            'email'    => 'required|email|unique:admins,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:owner,admin',
        ]);
        Admin::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);
        return redirect()->route('setting.index')->with('success', 'Akun berhasil ditambahkan');
    }

    public function deleteAdmin(Admin $admin)
    {
        if ($admin->id === Auth::guard('admin')->id()) {
            return back()->with('error', 'Tidak bisa hapus akun sendiri');
        }
        $admin->delete();
        return redirect()->route('setting.index')->with('success', 'Akun berhasil dihapus');
    }
}