@extends('layouts.admin')
@section('page-title', 'Pengaturan')
@section('page-subtitle', 'Konfigurasi sistem')

@section('content')
@if($errors->any())
    <div class="alert alert-error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
@endif

<div class="grid-2">
    <div class="card">
        <h3>👤 Profil Akun</h3>
        <div class="form-group" style="margin-top:12px;">
            <label>Nama Lengkap</label>
            <input type="text" value="{{ Auth::guard('admin')->user()->nama }}" readonly style="background:var(--gray-mid); cursor:not-allowed; opacity:0.7;">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="text" value="{{ Auth::guard('admin')->user()->email }}" readonly style="background:var(--gray-mid); cursor:not-allowed; opacity:0.7;">
        </div>
        <div class="form-group">
            <label>Role</label>
            <input type="text" value="{{ Auth::guard('admin')->user()->role == 'owner' ? '👑 Owner' : '🛠️ Admin' }}" readonly style="background:var(--gray-mid); cursor:not-allowed; opacity:0.7;">
        </div>
    </div>

    <div class="card">
        <h3>🔐 Ganti Password</h3>
        <form action="{{ route('change.password.post') }}" method="POST">
            @csrf
            <div class="form-group" style="margin-top:12px;">
                <label>Password Lama</label>
                <input type="password" name="current_password" required placeholder="••••••••">
            </div>
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password" required placeholder="Minimal 6 karakter">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">🔒 Ganti Password</button>
        </form>
    </div>
</div>
@endsection