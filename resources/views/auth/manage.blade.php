@extends('layouts.admin')
@section('page-title', 'Kelola Akun Admin')
@section('page-subtitle', 'Manajemen hak akses')

@section('content')
<div class="card">
    <div class="card-header">
        <span style="font-size:13px;color:var(--text-light);">Daftar akun admin & owner</span>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalTambah').classList.add('show')">+ Tambah Admin</button>
    </div>
    <table>
        <thead>
            <tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($admins as $i => $a)
            <tr>
                <td style="font-weight:600;">{{ $i+1 }}</td>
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
                        <span class="badge badge-warning">👑 OWNER</span>
                    @else
                        <span class="badge badge-info">🛠️ ADMIN</span>
                    @endif
                </td>
                <td>{{ $a->created_at->format('d/m/Y') }}</td>
                <td>
                    @if($a->id !== Auth::guard('admin')->id())
                        <form action="{{ route('admin.users.delete', $a) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus akun {{ $a->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn-icon" style="color:#ef4444;" title="Hapus">🗑️</button>
                        </form>
                    @else
                        <span style="color:var(--text-light);font-size:12px;">Akun Anda</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div class="modal-overlay" id="modalTambah">
    <div class="modal-box">
        <h3>👤 Tambah Akun Admin</h3>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" required placeholder="Nama lengkap">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="email@example.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Minimal 6 karakter">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="admin">🛠️ Admin (Kasir)</option>
                    <option value="owner">👑 Owner (Akses Penuh)</option>
                </select>
            </div>
            <div class="flex">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalTambah').classList.remove('show')">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection