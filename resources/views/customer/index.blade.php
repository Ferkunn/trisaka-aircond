@extends('layouts.admin')
@section('page-title', 'Data Customer')
@section('page-subtitle', \App\Models\Customer::count() . ' pelanggan terdaftar')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="filter-row" style="margin-bottom:0;">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari customer..." style="width:250px;">
            <button class="btn btn-primary btn-sm">Cari</button>
            @if($search)<a href="{{ route('customer.index') }}" class="btn btn-ghost btn-sm">Reset</a>@endif
        </form>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalTambah').classList.add('show')">+ Tambah Customer</button>
    </div>
    <table>
        <thead>
            <tr><th>Nama</th><th>HP</th><th>Tipe</th><th>Total Order</th><th>Total Nilai</th><th>Terakhir</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($customers as $c)
            @php
                $orderCount = $c->transaksis()->count();
                $totalNilai = $c->transaksis()->sum('total');
                $terakhir   = $c->transaksis()->latest()->first();
            @endphp
            <tr>
                <td><a href="{{ route('customer.show', $c) }}" style="font-weight:600;color:var(--accent);text-decoration:none;">{{ $c->nama }}</a></td>
                <td style="font-size:12px;">{{ $c->no_hp }}</td>
                <td><span class="badge {{ $c->tipe_badge }}">{{ $c->tipe_label }}</span></td>
                <td><span class="badge badge-info">{{ $orderCount }}×</span></td>
                <td style="font-weight:600;">Rp {{ number_format($totalNilai) }}</td>
                <td style="font-size:12px;color:var(--text-light);">{{ $terakhir ? $terakhir->created_at->format('d/m/y') : '-' }}</td>
                <td>
                    <button class="btn-icon" onclick="editCustomer({{ json_encode($c) }})" title="Edit">✏️</button>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $c->no_hp) }}" target="_blank" class="btn-icon" title="WA">📱</a>
                    <form action="{{ route('customer.destroy', $c) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf @method('DELETE')
                        <button class="btn-icon" style="color:#ef4444;">🗑️</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modalTambah">
    <div class="modal-box">
        <h3>👤 Tambah Customer Baru</h3>
        <form action="{{ route('customer.store') }}" method="POST">
            @csrf
            <div class="form-group"><label>Nama</label><input type="text" name="nama" required placeholder="Nama lengkap"></div>
            <div class="form-group"><label>No HP</label><input type="text" name="no_hp" required placeholder="08xx-xxxx-xxxx"></div>
            <div class="form-group"><label>Alamat</label><textarea name="alamat" rows="2" placeholder="Alamat lengkap..."></textarea></div>
            <div class="form-row">
                <div class="form-group"><label>Tipe Customer</label>
                    <select name="tipe">
                        <option value="reguler">Reguler</option>
                        <option value="kontrak">Kontrak</option>
                        <option value="korporat">Korporat</option>
                        <option value="premium">Premium</option>
                    </select>
                </div>
                <div class="form-group"><label>Catatan</label><textarea name="catatan" rows="2" placeholder="Catatan..."></textarea></div>
            </div>
            <div class="flex">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalTambah').classList.remove('show')">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal-overlay" id="modalEdit">
    <div class="modal-box">
        <h3>✏️ Edit Customer</h3>
        <form id="formEdit" method="POST">
            @csrf @method('PUT')
            <div class="form-group"><label>Nama</label><input type="text" name="nama" id="ec_nama" required></div>
            <div class="form-group"><label>No HP</label><input type="text" name="no_hp" id="ec_hp" required></div>
            <div class="form-group"><label>Alamat</label><textarea name="alamat" id="ec_alamat" rows="2"></textarea></div>
            <div class="form-row">
                <div class="form-group"><label>Tipe Customer</label>
                    <select name="tipe" id="ec_tipe">
                        <option value="reguler">Reguler</option>
                        <option value="kontrak">Kontrak</option>
                        <option value="korporat">Korporat</option>
                        <option value="premium">Premium</option>
                    </select>
                </div>
                <div class="form-group"><label>Catatan</label><textarea name="catatan" id="ec_catatan" rows="2"></textarea></div>
            </div>
            <div class="flex">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalEdit').classList.remove('show')">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">💾 Update</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function editCustomer(c) {
    document.getElementById('formEdit').action = '/admin/customer/' + c.id;
    document.getElementById('ec_nama').value    = c.nama;
    document.getElementById('ec_hp').value      = c.no_hp;
    document.getElementById('ec_alamat').value  = c.alamat || '';
    document.getElementById('ec_tipe').value    = c.tipe || 'reguler';
    document.getElementById('ec_catatan').value = c.catatan || '';
    document.getElementById('modalEdit').classList.add('show');
}
</script>
@endpush
@endsection
