@extends('layouts.admin')
@section('page-title', 'Data Layanan')
@section('page-subtitle', 'Kelola daftar layanan dan harga')

@section('content')
<div class="card">
    <div class="card-header">
        <span style="font-size:13px;color:var(--text-light);">Daftar layanan tersedia</span>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalTambah').classList.add('show')">+ Tambah Layanan</button>
    </div>
    <table>
        <thead>
            <tr><th>No</th><th>Nama Layanan</th><th>Harga</th><th>Estimasi Waktu</th><th>Catatan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($layanans as $i => $l)
            <tr>
                <td style="font-weight:600;">{{ $i+1 }}</td>
                <td>{{ $l->nama_layanan }}</td>
                <td style="font-weight:600;color:var(--gold);">Rp {{ number_format($l->harga) }}</td>
                <td>{{ $l->estimasi_waktu ?? '-' }}</td>
                <td style="font-size:13px;color:var(--text-light);">{{ $l->catatan ?? '-' }}</td>
                <td>
                    <button class="btn-icon" onclick="editLayanan({{ $l->id }}, '{{ $l->nama_layanan }}', {{ $l->harga }}, '{{ $l->estimasi_waktu }}', '{{ $l->catatan }}')" title="Edit">✏️</button>
                    <form action="{{ route('layanan.destroy', $l) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf @method('DELETE')
                        <button class="btn-icon" style="color:#ef4444;" title="Hapus">🗑️</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Tambah -->
<div class="modal-overlay" id="modalTambah">
    <div class="modal-box">
        <h3>⚙️ Tambah Layanan</h3>
        <form action="{{ route('layanan.store') }}" method="POST">
            @csrf
            <div class="form-group"><label>Nama Layanan</label><input type="text" name="nama_layanan" required></div>
            <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" required></div>
            <div class="form-group"><label>Estimasi Waktu</label><input type="text" name="estimasi_waktu" placeholder="contoh: 1-2 jam"></div>
            <div class="form-group"><label>Catatan</label><textarea name="catatan" rows="3"></textarea></div>
            <div class="flex">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalTambah').classList.remove('show')">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal-overlay" id="modalEdit">
    <div class="modal-box">
        <h3>✏️ Edit Layanan</h3>
        <form id="formEdit" method="POST">
            @csrf @method('PUT')
            <div class="form-group"><label>Nama Layanan</label><input type="text" name="nama_layanan" id="edit_nama" required></div>
            <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" id="edit_harga" required></div>
            <div class="form-group"><label>Estimasi Waktu</label><input type="text" name="estimasi_waktu" id="edit_estimasi"></div>
            <div class="form-group"><label>Catatan</label><textarea name="catatan" id="edit_catatan" rows="3"></textarea></div>
            <div class="flex">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalEdit').classList.remove('show')">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">💾 Update</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function editLayanan(id, nama, harga, estimasi, catatan) {
    document.getElementById('formEdit').action = '/admin/layanan/' + id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_harga').value = harga;
    document.getElementById('edit_estimasi').value = estimasi || '';
    document.getElementById('edit_catatan').value = catatan || '';
    document.getElementById('modalEdit').classList.add('show');
}
</script>
@endpush
@endsection