@extends('layouts.admin')
@section('page-title', 'Data Teknisi')
@section('page-subtitle', \App\Models\Teknisi::count() . ' teknisi aktif')

@section('content')
<div class="card">
    <div class="card-header">
        <span style="font-size:13px;color:var(--text-light);">{{ $teknisis->count() }} teknisi terdaftar</span>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalTambah').classList.add('show')">+ Tambah Teknisi</button>
    </div>

    <div class="grid-tech">
        @foreach($teknisis as $t)
        <div class="tech-card">
            <div class="tech-avatar-lg">{{ strtoupper(substr($t->nama, 0, 2)) }}</div>
            <div class="tech-name">{{ $t->nama }}</div>
            <div class="tech-role">{{ $t->jabatan }}</div>
            <div class="tech-stats">
                <div class="tech-stat-item">
                    <div class="val">{{ $t->jadwals_count }}</div>
                    <div class="lbl">Job/Bln</div>
                </div>
                <div class="tech-stat-item">
                    <div class="val" style="font-size:13px;">{{ $t->rating ?? '-' }}★</div>
                    <div class="lbl">Rating</div>
                </div>
            </div>
            @if($t->gaji > 0)
            <div style="font-size:11px;color:var(--text-light);margin-bottom:6px;">Gaji: Rp {{ number_format($t->gaji) }}</div>
            @endif
            <div class="tech-status {{ ($t->status ?? 'aktif') == 'aktif' ? 'active' : '' }}">● {{ ucfirst($t->status ?? 'aktif') }}</div>
            <div style="margin-top:10px;display:flex;gap:6px;justify-content:center;">
                <button class="btn btn-ghost btn-sm" onclick="editTeknisi({{ json_encode($t) }})">✏️ Edit</button>
                <form action="{{ route('teknisi.destroy', $t) }}" method="POST" onsubmit="return confirm('Yakin?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-ghost btn-sm" style="color:#ef4444;">🗑️</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Jadwal Hari Ini --}}
<div class="card">
    <h3>📅 Jadwal Teknisi Hari Ini ({{ now()->format('d/m/Y') }})</h3>
    @foreach($teknisis as $t)
        <div style="padding:10px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;">
            <div class="tech-avatar">{{ strtoupper(substr($t->nama, 0, 2)) }}</div>
            <strong style="font-size:13px;min-width:120px;">{{ $t->nama }}</strong>
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                @if(isset($jadwalHariIni[$t->id]))
                    @foreach($jadwalHariIni[$t->id] as $j)
                        <span class="badge badge-info">{{ $j->jam ? \Carbon\Carbon::parse($j->jam)->format('H:i') : '-' }} {{ $j->layanan_nama }}</span>
                    @endforeach
                @else
                    <span style="color:var(--text-light);font-size:12px;">— FREE —</span>
                @endif
            </div>
        </div>
    @endforeach
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modalTambah">
    <div class="modal-box">
        <h3>👷 Tambah Teknisi</h3>
        <form action="{{ route('teknisi.store') }}" method="POST">
            @csrf
            <div class="form-group"><label>Nama</label><input type="text" name="nama" required></div>
            <div class="form-group"><label>No HP</label><input type="text" name="no_hp" required></div>
            <div class="form-group"><label>Jabatan</label>
                <select name="jabatan" required>
                    <option value="Teknisi Junior">Teknisi Junior</option>
                    <option value="Teknisi Senior">Teknisi Senior</option>
                    <option value="Kepala Teknisi">Kepala Teknisi</option>
                </select>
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
        <h3>✏️ Edit Teknisi</h3>
        <form id="formEdit" method="POST">
            @csrf @method('PUT')
            <div class="form-group"><label>Nama</label><input type="text" name="nama" id="et_nama" required></div>
            <div class="form-group"><label>No HP</label><input type="text" name="no_hp" id="et_hp" required></div>
            <div class="form-group"><label>Jabatan</label>
                <select name="jabatan" id="et_jabatan" required>
                    <option value="Teknisi Junior">Teknisi Junior</option>
                    <option value="Teknisi Senior">Teknisi Senior</option>
                    <option value="Kepala Teknisi">Kepala Teknisi</option>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Rating (1-5)</label><input type="number" name="rating" id="et_rating" min="1" max="5" step="0.1"></div>
                <div class="form-group"><label>Gaji (Rp)</label><input type="number" name="gaji" id="et_gaji" min="0"></div>
            </div>
            <div class="form-group"><label>Status</label>
                <select name="status" id="et_status">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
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
function editTeknisi(t) {
    document.getElementById('formEdit').action = '/admin/teknisi/' + t.id;
    document.getElementById('et_nama').value    = t.nama;
    document.getElementById('et_hp').value      = t.no_hp;
    document.getElementById('et_jabatan').value = t.jabatan;
    document.getElementById('et_rating').value  = t.rating || '';
    document.getElementById('et_gaji').value    = t.gaji || '';
    document.getElementById('et_status').value  = t.status || 'aktif';
    document.getElementById('modalEdit').classList.add('show');
}
</script>
@endpush
@endsection