@extends('layouts.admin')
@section('page-title', 'Data Produk')
@section('page-subtitle', 'Stok & harga produk')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="tabs">
            <a href="{{ route('produk.index', ['kategori'=>'semua']) }}"      class="tab {{ $kategori=='semua'      ?'active':'' }}">Semua</a>
            <a href="{{ route('produk.index', ['kategori'=>'ac_baru']) }}"    class="tab {{ $kategori=='ac_baru'    ?'active':'' }}">AC Baru</a>
            <a href="{{ route('produk.index', ['kategori'=>'ac_second']) }}"  class="tab {{ $kategori=='ac_second'  ?'active':'' }}">AC Second</a>
            <a href="{{ route('produk.index', ['kategori'=>'spare_part']) }}" class="tab {{ $kategori=='spare_part' ?'active':'' }}">Spare Part</a>
            <a href="{{ route('produk.index', ['kategori'=>'freon']) }}"      class="tab {{ $kategori=='freon'      ?'active':'' }}">Freon</a>
        </div>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalTambah').classList.add('show')">+ Tambah Produk</button>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nama Produk</th><th>Kategori</th><th>Stok</th>
                <th>Harga Beli</th><th>Harga Jual</th><th>Margin</th>
                @if($kategori=='ac_second')<th>Kondisi</th>@endif
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produks as $p)
            <tr>
                <td style="font-weight:600;">{{ $p->nama_produk }}</td>
                <td><span class="badge badge-info">{{ $p->kategori_label }}</span></td>
                <td>
                    @if($p->stok <= 5)
                        <span style="color:#ef4444;font-weight:600;">{{ $p->stok }} ⚠️</span>
                    @else
                        {{ $p->stok }}
                    @endif
                </td>
                <td>Rp {{ number_format($p->harga_beli) }}</td>
                <td style="font-weight:600;">Rp {{ number_format($p->harga) }}</td>
                <td>
                    @if($p->harga_beli > 0)
                        <span style="color:#16a34a;font-weight:600;">~{{ $p->margin }}%</span>
                    @else
                        <span style="color:var(--text-light);">-</span>
                    @endif
                </td>
                @if($kategori=='ac_second')<td>{{ $p->kondisi }}%</td>@endif
                <td>
                    <button class="btn-icon" onclick="editProduk({{ json_encode($p) }})" title="Edit">✏️</button>
                    <form action="{{ route('produk.destroy', $p) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin?')">
                        @csrf @method('DELETE')
                        <button class="btn-icon" style="color:#ef4444;">🗑️</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:var(--text-light);padding:30px;">Belum ada produk</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modalTambah">
    <div class="modal-box">
        <h3>📦 Tambah Produk</h3>
        <form action="{{ route('produk.store') }}" method="POST">
            @csrf
            <div class="form-group"><label>Kategori</label>
                <select name="kategori" required>
                    <option value="ac_baru"    {{ $kategori=='ac_baru'    ?'selected':'' }}>AC Baru</option>
                    <option value="ac_second"  {{ $kategori=='ac_second'  ?'selected':'' }}>AC Second</option>
                    <option value="spare_part" {{ $kategori=='spare_part' ?'selected':'' }}>Spare Part</option>
                    <option value="freon"      {{ $kategori=='freon'      ?'selected':'' }}>Freon</option>
                </select>
            </div>
            <div class="form-group"><label>Nama Produk</label><input type="text" name="nama_produk" required></div>
            <div class="form-row">
                <div class="form-group"><label>Merk</label><input type="text" name="merk"></div>
                <div class="form-group"><label>PK</label><input type="text" name="pk"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Harga Beli (Rp)</label><input type="number" name="harga_beli" value="0"></div>
                <div class="form-group"><label>Harga Jual (Rp)</label><input type="number" name="harga" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Stok</label><input type="number" name="stok" value="0" required></div>
                <div class="form-group"><label>Kondisi % (second)</label><input type="number" name="kondisi" min="0" max="100"></div>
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
        <h3>✏️ Edit Produk</h3>
        <form id="formEdit" method="POST">
            @csrf @method('PUT')
            <div class="form-group"><label>Nama</label><input type="text" name="nama_produk" id="ep_nama" required></div>
            <div class="form-row">
                <div class="form-group"><label>Merk</label><input type="text" name="merk" id="ep_merk"></div>
                <div class="form-group"><label>PK</label><input type="text" name="pk" id="ep_pk"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Harga Beli (Rp)</label><input type="number" name="harga_beli" id="ep_harga_beli"></div>
                <div class="form-group"><label>Harga Jual (Rp)</label><input type="number" name="harga" id="ep_harga" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Stok</label><input type="number" name="stok" id="ep_stok" required></div>
                <div class="form-group"><label>Kondisi %</label><input type="number" name="kondisi" id="ep_kondisi" min="0" max="100"></div>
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
function editProduk(p) {
    document.getElementById('formEdit').action = '/admin/produk/' + p.id;
    document.getElementById('ep_nama').value       = p.nama_produk;
    document.getElementById('ep_merk').value       = p.merk || '';
    document.getElementById('ep_pk').value         = p.pk || '';
    document.getElementById('ep_harga_beli').value = p.harga_beli || 0;
    document.getElementById('ep_harga').value      = p.harga;
    document.getElementById('ep_stok').value       = p.stok;
    document.getElementById('ep_kondisi').value    = p.kondisi || '';
    document.getElementById('modalEdit').classList.add('show');
}
</script>
@endpush
@endsection
