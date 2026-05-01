@extends('layouts.admin')
@section('page-title', 'Maintenance Kontrak')
@section('page-subtitle', ($aktif->count() + $segeraHabis->count()) . ' kontrak aktif')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <span style="font-size:13px;color:var(--text-light);">
                {{ $aktif->count() }} aktif ·
                <span style="color:#ef4444;">{{ $segeraHabis->count() }} segera habis</span>
            </span>
        </div>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalTambah').classList.add('show')">+ Tambah Kontrak</button>
    </div>

    {{-- SEGERA HABIS --}}
    @if($segeraHabis->count() > 0)
    <div style="margin-bottom:20px;">
        <h3 style="color:#ef4444;margin-bottom:12px;">⚠️ Segera Habis ({{ $segeraHabis->count() }})</h3>
        @foreach($segeraHabis as $k)
        <div class="contract-card" style="border-left:4px solid #ef4444;">
            <div class="contract-header">
                <div>
                    <h4>{{ $k->customer->nama }}</h4>
                    <small style="color:var(--text-light);">PIC: {{ $k->nama_pic ?? '-' }}</small>
                </div>
                <span class="badge badge-danger">Segera Habis</span>
            </div>
            <div class="contract-stats">
                <span>🔧 {{ $k->jumlah_unit }} Unit AC</span>
                <span>📅 {{ $k->jadwal_label }}</span>
                <span>💰 Rp {{ number_format($k->nilai_kontrak) }}</span>
                <span>⏰ Exp: {{ $k->tanggal_expired->format('d/m/y') }} ({{ $k->sisa_hari }} hari)</span>
            </div>
            <div class="progress-bar">
                <div class="fill red" style="width:{{ $k->progress }}%"></div>
            </div>
            <div class="flex" style="margin-top:8px;">
                <button class="btn btn-warning btn-sm" onclick="perpanjangKontrak({{ $k->id }}, {{ $k->nilai_kontrak }})">🔄 Perpanjang</button>
                <form action="{{ route('kontrak.destroy', $k) }}" method="POST" onsubmit="return confirm('Hapus kontrak?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-ghost btn-sm" style="color:#ef4444;">🗑️</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- AKTIF --}}
    <h3 style="margin-bottom:12px;">✅ Kontrak Aktif ({{ $aktif->count() }})</h3>
    @forelse($aktif as $k)
    <div class="contract-card" style="border-left:4px solid #22c55e;">
        <div class="contract-header">
            <div>
                <h4>{{ $k->customer->nama }}</h4>
                <small style="color:var(--text-light);">PIC: {{ $k->nama_pic ?? '-' }}</small>
            </div>
            <span class="badge badge-success">Aktif</span>
        </div>
        <div class="contract-stats">
            <span>🔧 {{ $k->jumlah_unit }} Unit AC</span>
            <span>📅 {{ $k->jadwal_label }}</span>
            <span>💰 Rp {{ number_format($k->nilai_kontrak) }}</span>
            <span>⏰ Exp: {{ $k->tanggal_expired->format('d/m/y') }} ({{ $k->sisa_hari }} hari)</span>
        </div>
        <div class="progress-bar">
            <div class="fill {{ $k->progress >= 80 ? 'green' : ($k->progress >= 50 ? 'orange' : 'red') }}" style="width:{{ $k->progress }}%"></div>
        </div>
        <p style="font-size:11px;color:var(--text-light);margin:4px 0;">{{ $k->progress }}% masa kontrak berjalan</p>
        <div class="flex" style="margin-top:8px;">
            <button class="btn btn-primary btn-sm" onclick="perpanjangKontrak({{ $k->id }}, {{ $k->nilai_kontrak }})">🔄 Perpanjang</button>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $k->customer->no_hp) }}" target="_blank" class="btn btn-success btn-sm">📱 WA</a>
            <form action="{{ route('kontrak.destroy', $k) }}" method="POST" onsubmit="return confirm('Hapus kontrak?')">
                @csrf @method('DELETE')
                <button class="btn btn-ghost btn-sm" style="color:#ef4444;">🗑️</button>
            </form>
        </div>
    </div>
    @empty
        <p style="color:var(--text-light);text-align:center;padding:20px;">Belum ada kontrak aktif</p>
    @endforelse

    {{-- EXPIRED --}}
    @if($expired->count() > 0)
    <h3 style="margin-top:20px;margin-bottom:12px;color:var(--text-light);">❌ Expired Terakhir</h3>
    <table>
        <thead><tr><th>Customer</th><th>Unit</th><th>Nilai</th><th>Expired</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($expired as $k)
            <tr>
                <td>{{ $k->customer->nama }}</td>
                <td>{{ $k->jumlah_unit }} unit</td>
                <td>Rp {{ number_format($k->nilai_kontrak) }}</td>
                <td style="color:#ef4444;">{{ $k->tanggal_expired->format('d/m/Y') }}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="perpanjangKontrak({{ $k->id }}, {{ $k->nilai_kontrak }})">Perpanjang</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modalTambah">
    <div class="modal-box">
        <h3>📋 Tambah Kontrak Maintenance</h3>
        <form action="{{ route('kontrak.store') }}" method="POST">
            @csrf
            <div class="form-group"><label>Customer</label>
                <select name="customer_id" required>
                    <option value="">-- Pilih Customer --</option>
                    @foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->nama }}</option>@endforeach
                </select>
            </div>
            <div class="form-group"><label>Nama PIC</label><input type="text" name="nama_pic" placeholder="Nama kontak person"></div>
            <div class="form-row">
                <div class="form-group"><label>Jumlah Unit AC</label><input type="number" name="jumlah_unit" value="1" min="1" required></div>
                <div class="form-group"><label>Jadwal</label>
                    <select name="jadwal_tipe" required>
                        <option value="mingguan">Mingguan</option>
                        <option value="2_minggu">2 Minggu</option>
                        <option value="bulanan" selected>Bulanan</option>
                        <option value="3_bulan">3 Bulan</option>
                        <option value="6_bulan">6 Bulan</option>
                        <option value="tahunan">Tahunan</option>
                    </select>
                </div>
            </div>
            <div class="form-group"><label>Nilai Kontrak (Rp)</label><input type="number" name="nilai_kontrak" required min="0"></div>
            <div class="form-row">
                <div class="form-group"><label>Tanggal Mulai</label><input type="date" name="tanggal_mulai" value="{{ date('Y-m-d') }}" required></div>
                <div class="form-group"><label>Tanggal Expired</label><input type="date" name="tanggal_expired" required></div>
            </div>
            <div class="form-group"><label>Catatan</label><textarea name="catatan" rows="2"></textarea></div>
            <div class="flex">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalTambah').classList.remove('show')">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Perpanjang --}}
<div class="modal-overlay" id="modalPerpanjang">
    <div class="modal-box">
        <h3>🔄 Perpanjang Kontrak</h3>
        <form id="formPerpanjang" method="POST">
            @csrf
            <div class="form-group"><label>Tanggal Expired Baru</label><input type="date" name="tanggal_expired" required></div>
            <div class="form-group"><label>Nilai Kontrak (Rp)</label><input type="number" name="nilai_kontrak" id="perpanjangNilai" required></div>
            <div class="flex">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalPerpanjang').classList.remove('show')">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">✅ Perpanjang</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function perpanjangKontrak(id, nilai) {
    document.getElementById('formPerpanjang').action = '/admin/kontrak/' + id + '/perpanjang';
    document.getElementById('perpanjangNilai').value = nilai;
    document.getElementById('modalPerpanjang').classList.add('show');
}
</script>
@endpush
@endsection