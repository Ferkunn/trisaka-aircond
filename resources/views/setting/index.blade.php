@extends('layouts.admin')
@section('page-title', 'Pengaturan')
@section('page-subtitle', 'Konfigurasi sistem')

@section('content')
<div class="grid-2">
    {{-- PROFIL AKUN --}}
    <div class="card">
        <h3>👤 Profil Akun</h3>
        <form action="{{ route('setting.profil') }}" method="POST" style="margin-top:14px;">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="{{ Auth::guard('admin')->user()->nama }}" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ Auth::guard('admin')->user()->email }}" required>
            </div>
            <div class="form-group">
                <label>Role</label>
                <input type="text" value="{{ Auth::guard('admin')->user()->role == 'owner' ? '👑 Owner' : '🛠️ Admin' }}" readonly style="background:rgba(0,0,0,0.4); opacity: 0.8;">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">💾 Simpan Profil</button>
        </form>
    </div>

    {{-- GANTI PASSWORD --}}
    <div class="card">
        <h3>🔐 Keamanan</h3>
        <form action="{{ route('setting.password') }}" method="POST" style="margin-top:14px;">
            @csrf
            <div class="form-group">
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

{{-- MANAJEMEN USER --}}
<div class="card">
    <div class="card-header">
        <h3>👥 Manajemen User</h3>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalTambahAdmin').classList.add('show')">+ Tambah</button>
    </div>
    <table>
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($admins as $a)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:32px;height:32px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;font-size:12px;">
                            {{ strtoupper(substr($a->nama, 0, 1)) }}
                        </div>
                        <span style="font-weight:600;">{{ $a->nama }}</span>
                    </div>
                </td>
                <td>{{ $a->email }}</td>
                <td>
                    @if($a->role == 'owner')
                        <span class="badge badge-warning">👑 Owner</span>
                    @else
                        <span class="badge badge-info">🛠️ Admin</span>
                    @endif
                </td>
                <td>
                    @if($a->id !== Auth::guard('admin')->id())
                        <form action="{{ route('setting.admin.delete', $a) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus akun {{ $a->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn-icon" style="color:#ef4444;">🗑️</button>
                        </form>
                    @else
                        <span style="font-size:11px;color:var(--text-light);">Akun aktif</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- PENGATURAN SISTEM --}}
<div class="card">
    <h3>⚙️ Sistem</h3>
    <form action="{{ route('setting.sistem') }}" method="POST" style="margin-top:14px;">
        @csrf
        <div class="grid-2">
            <div>
                <div class="form-group">
                    <label>Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" value="{{ $settings['nama_perusahaan'] ?? 'Trisaka Aircond' }}">
                </div>
                <div class="form-group">
                    <label>Target Omzet Bulanan (Rp)</label>
                    <input type="number" name="target_omzet_bulanan" value="{{ $settings['target_omzet_bulanan'] ?? 80000000 }}">
                </div>
            </div>
            <div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" value="{{ $settings['alamat'] ?? 'Yogyakarta' }}">
                </div>
                <div class="form-group">
                    <label>No WhatsApp</label>
                    <input type="text" name="no_wa" value="{{ $settings['no_wa'] ?? '6282124223959' }}">
                </div>
            </div>
        </div>

        {{-- Status Sistem --}}
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:16px 0;">
            <div style="padding:14px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.2);border-radius:10px;text-align:center;box-shadow:inset 0 0 10px rgba(16,185,129,0.05);">
                <div style="font-size:20px;">🖨️</div>
                <div style="font-size:12px;font-weight:600;margin-top:4px;color:var(--white);">Printer Thermal</div>
                <div style="font-size:11px;color:#34D399;">● Terhubung</div>
            </div>
            <div style="padding:14px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.2);border-radius:10px;text-align:center;box-shadow:inset 0 0 10px rgba(16,185,129,0.05);">
                <div style="font-size:20px;">💾</div>
                <div style="font-size:12px;font-weight:600;margin-top:4px;color:var(--white);">Backup Otomatis</div>
                <div style="font-size:11px;color:#34D399;">● Aktif</div>
            </div>
            <div style="padding:14px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.2);border-radius:10px;text-align:center;box-shadow:inset 0 0 10px rgba(16,185,129,0.05);">
                <div style="font-size:20px;">📱</div>
                <div style="font-size:12px;font-weight:600;margin-top:4px;color:var(--white);">Notifikasi WA</div>
                <div style="font-size:11px;color:#34D399;">● Aktif</div>
            </div>
            <div style="padding:14px;background:rgba(212,175,55,0.1);border:1px solid rgba(212,175,55,0.2);border-radius:10px;text-align:center;box-shadow:inset 0 0 10px rgba(212,175,55,0.05);">
                <div style="font-size:20px;">🌙</div>
                <div style="font-size:12px;font-weight:600;margin-top:4px;color:var(--gold);">Mode Gelap</div>
                <div style="font-size:11px;color:var(--gold);">● Aktif (Permanen)</div>
            </div>
        </div>

        <div class="flex">
            <button type="submit" class="btn btn-primary" style="flex:1;">💾 Simpan Pengaturan</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-ghost">📊 Backup Database</a>
        </div>
    </form>
</div>

{{-- Modal Tambah Admin --}}
<div class="modal-overlay" id="modalTambahAdmin">
    <div class="modal-box">
        <h3>👤 Tambah Akun</h3>
        <form action="{{ route('setting.admin.add') }}" method="POST">
            @csrf
            <div class="form-group"><label>Nama</label><input type="text" name="nama" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
            <div class="form-group"><label>Role</label>
                <select name="role" required>
                    <option value="admin">🛠️ Admin</option>
                    <option value="owner">👑 Owner</option>
                </select>
            </div>
            <div class="flex">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalTambahAdmin').classList.remove('show')">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">💾 Tambah</button>
            </div>
        </form>
    </div>
</div>
@endsection