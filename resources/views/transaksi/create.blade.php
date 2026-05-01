@extends('layouts.admin')
@section('page-title', 'Kasir / Transaksi')
@section('page-subtitle', 'Buat dan kelola transaksi harian')

@section('content')
@if($errors->any())
<div class="alert alert-error">
    @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
</div>
@endif

<form action="{{ route('transaksi.store') }}" method="POST" id="formTransaksi">
@csrf
<div class="grid-3">
    {{-- LEFT SIDE - FORM --}}
    <div>
        {{-- Data Customer --}}
        <div class="card">
            <h3>👤 Data Customer</h3>
            <div class="form-row" style="margin-top:12px;">
                <div class="form-group">
                    <label>Pilih Customer</label>
                    <select name="customer_id" id="customerSelect" required onchange="updateCustomerInfo()">
                        <option value="">-- Pilih / Cari --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" data-nama="{{ $c->nama }}" data-hp="{{ $c->no_hp }}" data-alamat="{{ $c->alamat }}">{{ $c->nama }} - {{ $c->no_hp }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" id="custHp" placeholder="Otomatis terisi" readonly style="background:var(--gray-mid); cursor:not-allowed; opacity:0.7;">
                </div>
            </div>
            <div class="form-group">
                <label>Alamat Lokasi</label>
                <input type="text" id="custAlamat" placeholder="Otomatis terisi" readonly style="background:var(--gray-mid); cursor:not-allowed; opacity:0.7;">
            </div>
        </div>

        {{-- Pilih Layanan --}}
        <div class="card">
            <h3>🔧 Pilih Layanan</h3>
            <div class="layanan-grid" style="margin-top:12px;">
                @foreach($layanans as $l)
                    <label class="layanan-option" id="lo-{{ $l->id }}" onclick="toggleLayanan({{ $l->id }}, '{{ $l->nama_layanan }}', {{ $l->harga }})">
                        <div class="lo-name">{{ $l->nama_layanan }}</div>
                        <div class="lo-price">Rp {{ number_format($l->harga) }}</div>
                    </label>
                @endforeach
            </div>
            <div id="layananContainer"></div>
        </div>

        {{-- Tambah Produk --}}
        <div class="card">
            <div class="card-header">
                <h3>📦 Tambah Produk (opsional)</h3>
                <button type="button" class="btn btn-ghost btn-sm" onclick="tambahProduk()">+ Produk</button>
            </div>
            <div id="produkContainer"></div>
        </div>

        {{-- Biaya & Jadwal --}}
        <div class="grid-2">
            <div class="card">
                <h3>💲 Biaya Tambahan</h3>
                <div class="form-group">
                    <label>Diskon (Rp)</label>
                    <input type="number" name="diskon" id="diskon" value="0" min="0" onchange="hitungTotal()">
                </div>
                <div class="form-group">
                    <label>Total Manual (override)</label>
                    <input type="number" name="manual_total" id="manualTotal" min="0" placeholder="Kosongkan = otomatis">
                </div>
                <div class="form-group">
                    <label>Catatan Teknisi</label>
                    <textarea name="catatan" rows="2" placeholder="Catatan untuk teknisi..."></textarea>
                </div>
            </div>
            <div class="card">
                <h3>📅 Jadwal & Teknisi</h3>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal_pengerjaan" value="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label>Jam</label>
                    <input type="time" name="jam_pengerjaan" value="09:00">
                </div>
                <div class="form-group">
                    <label>Teknisi</label>
                    <select name="teknisi_id">
                        <option value="">-- Pilih Teknisi --</option>
                        @foreach($teknisis as $tk)
                            <option value="{{ $tk->id }}">{{ $tk->nama }} ({{ $tk->jabatan }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="pending">⏳ Pending</option>
                            <option value="dalam_pengerjaan">🔄 Proses</option>
                            <option value="selesai">✅ Lunas</option>
                            <option value="belum_bayar">🔴 Belum Bayar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Metode Bayar</label>
                        <select name="metode_bayar" required>
                            <option value="cash">💵 Cash</option>
                            <option value="transfer">🏦 Transfer</option>
                            <option value="qris">📱 QRIS</option>
                            <option value="hutang">📝 Hutang</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex" style="margin-top:10px;">
            <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;padding:12px;">💾 Simpan & Cetak</button>
            <button type="button" class="btn btn-success" style="padding:12px;" onclick="kirimWA()">📱 Kirim WA</button>
            <button type="reset" class="btn btn-ghost" style="padding:12px;" onclick="resetForm()">🔄 Reset</button>
        </div>
    </div>

    {{-- RIGHT SIDE - NOTA PREVIEW --}}
    <div>
        <div class="card" style="position:sticky;top:80px;">
            <h3>🧾 Preview Nota</h3>
            <small style="color:var(--gray-text);">Otomatis update</small>
            <div class="nota-preview" style="margin-top:14px;">
                <div class="nota-header">
                    <h3>TRISAKA.AIRCOND</h3>
                    <p>Spesialis AC Jogja Profesional & Terpercaya</p>
                    <p>📍 Yogyakarta | ☎ 0821-2422-3959</p>
                </div>
                <p style="font-size:12px;color:var(--gray-text);">Invoice #{{ $noNota }} · {{ now()->format('d F Y') }}</p>
                <p style="font-size:12px;color:var(--white-soft);">Kepada: <strong id="notaCust">-</strong></p>
                <div class="nota-line"></div>
                <table style="font-size:12px;color:var(--white-soft);">
                    <thead><tr><th style="background:transparent;font-size:11px;color:var(--white-soft);">Layanan</th><th style="background:transparent;font-size:11px;text-align:right;color:var(--white-soft);">Harga</th></tr></thead>
                    <tbody id="notaItems">
                        <tr><td colspan="2" style="color:var(--gray-text);text-align:center;padding:20px;">— Pilih layanan —</td></tr>
                    </tbody>
                </table>
                <div class="nota-line"></div>
                <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--white-soft);">
                    <span>Subtotal</span><span id="notaSubtotal">Rp 0</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-top:4px;color:var(--white-soft);" id="notaDiskonRow" style="display:none;">
                    <span>Diskon</span><span id="notaDiskon">-Rp 0</span>
                </div>
                <div class="nota-line"></div>
                <div style="display:flex;justify-content:space-between;font-weight:800;font-size:16px;color:var(--accent);">
                    <span>TOTAL</span><span id="notaTotal">Rp 0</span>
                </div>
                <div class="nota-line"></div>
                <p style="font-size:11px;text-align:center;color:var(--gray-text);margin-top:10px;">Terima kasih telah mempercayakan AC Anda!</p>
                <p style="font-size:10px;text-align:center;color:var(--gray-text);">TRISAKA.AIRCOND · wa.me/6282124223959</p>
            </div>

            {{-- Summary --}}
            <div style="display:flex;justify-content:space-between;margin-top:16px;padding:14px;background:rgba(201, 168, 76, 0.1);border:1px solid var(--border);border-radius:10px;">
                <div style="text-align:center;">
                    <div style="font-size:18px;font-weight:800;color:var(--accent);" id="summaryTotal">Rp 0</div>
                    <div style="font-size:11px;color:var(--text-light);">Total Tagihan</div>
                </div>
                <div style="text-align:center;">
                    <div style="font-size:18px;font-weight:800; color:var(--text);" id="summaryItems">0</div>
                    <div style="font-size:11px;color:var(--text-light);">Item Dipilih</div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

@push('scripts')
<script>
let selectedLayanan = {};
let produkCount = 0;

function updateCustomerInfo() {
    let sel = document.getElementById('customerSelect');
    let opt = sel.selectedOptions[0];
    document.getElementById('custHp').value = opt.dataset.hp || '';
    document.getElementById('custAlamat').value = opt.dataset.alamat || '';
    document.getElementById('notaCust').textContent = opt.dataset.nama || '-';
}

function toggleLayanan(id, nama, harga) {
    let el = document.getElementById('lo-' + id);
    if (selectedLayanan[id]) {
        delete selectedLayanan[id];
        el.classList.remove('selected');
    } else {
        selectedLayanan[id] = { nama, harga, qty: 1 };
        el.classList.add('selected');
    }
    renderLayananInputs();
    hitungTotal();
}

function renderLayananInputs() {
    let container = document.getElementById('layananContainer');
    let html = '';
    for (let id in selectedLayanan) {
        let l = selectedLayanan[id];
        html += `<div class="form-inline mb-10" style="margin-top:8px;">
            <input type="hidden" name="layanan_id[]" value="${id}">
            <span style="flex:1;font-size:13px;font-weight:500;">${l.nama}</span>
            <span style="font-size:12px;color:var(--text-light);">×</span>
            <input type="number" name="layanan_qty[]" value="${l.qty}" min="1" style="width:60px;padding:6px;border:1px solid var(--border);border-radius:6px;font-size:13px;text-align:center;" onchange="updateLayananQty(${id}, this.value)">
            <span style="font-size:12px;color:var(--text-light);">= Rp ${(l.harga * l.qty).toLocaleString('id-ID')}</span>
        </div>`;
    }
    container.innerHTML = html;
}

function updateLayananQty(id, qty) {
    if (selectedLayanan[id]) {
        selectedLayanan[id].qty = parseInt(qty) || 1;
        renderLayananInputs();
        hitungTotal();
    }
}

function tambahProduk() {
    produkCount++;
    let html = `<div class="form-inline mb-10" id="produk-row-${produkCount}">
        <select name="produk_id[]" style="flex:2;padding:8px;border:1px solid var(--border);border-radius:8px;font-size:13px;" onchange="hitungTotal()">
            <option value="">-- Pilih Produk --</option>
            @foreach($produks as $p)
                <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">{{ $p->nama_produk }} (stok:{{ $p->stok }}) - Rp {{ number_format($p->harga) }}</option>
            @endforeach
        </select>
        <input type="number" name="produk_qty[]" value="1" min="1" style="width:60px;padding:8px;border:1px solid var(--border);border-radius:8px;font-size:13px;text-align:center;" onchange="hitungTotal()">
        <button type="button" class="btn-icon" onclick="document.getElementById('produk-row-${produkCount}').remove();hitungTotal();">✕</button>
    </div>`;
    document.getElementById('produkContainer').insertAdjacentHTML('beforeend', html);
}

function hitungTotal() {
    let subtotal = 0;
    let itemCount = 0;

    for (let id in selectedLayanan) {
        let l = selectedLayanan[id];
        subtotal += l.harga * l.qty;
        itemCount += l.qty;
    }

    document.querySelectorAll('[id^="produk-row-"]').forEach(row => {
        let sel = row.querySelector('select');
        let qty = row.querySelector('input[type="number"]');
        if (sel && sel.value) {
            let harga = parseFloat(sel.selectedOptions[0].dataset.harga) || 0;
            subtotal += harga * (parseInt(qty.value) || 1);
            itemCount++;
        }
    });

    let diskon = parseFloat(document.getElementById('diskon').value) || 0;
    let total = subtotal - diskon;

    // Update Nota Preview
    let notaHtml = '';
    for (let id in selectedLayanan) {
        let l = selectedLayanan[id];
        notaHtml += `<tr><td style="font-size:12px;">${l.nama} ×${l.qty}</td><td style="text-align:right;font-size:12px;">Rp ${(l.harga * l.qty).toLocaleString('id-ID')}</td></tr>`;
    }
    document.querySelectorAll('[id^="produk-row-"]').forEach(row => {
        let sel = row.querySelector('select');
        let qty = row.querySelector('input[type="number"]');
        if (sel && sel.value) {
            let harga = parseFloat(sel.selectedOptions[0].dataset.harga) || 0;
            let q = parseInt(qty.value) || 1;
            notaHtml += `<tr><td style="font-size:12px;">${sel.selectedOptions[0].text.split(' - ')[0]} ×${q}</td><td style="text-align:right;font-size:12px;">Rp ${(harga * q).toLocaleString('id-ID')}</td></tr>`;
        }
    });
    if (!notaHtml) notaHtml = '<tr><td colspan="2" style="color:var(--text-light);text-align:center;padding:20px;">— Pilih layanan —</td></tr>';
    document.getElementById('notaItems').innerHTML = notaHtml;
    document.getElementById('notaSubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('notaDiskon').textContent = '-Rp ' + diskon.toLocaleString('id-ID');
    document.getElementById('notaTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('summaryTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('summaryItems').textContent = itemCount;
}

function resetForm() {
    selectedLayanan = {};
    document.querySelectorAll('.layanan-option').forEach(el => el.classList.remove('selected'));
    document.getElementById('layananContainer').innerHTML = '';
    document.getElementById('produkContainer').innerHTML = '';
    hitungTotal();
}

function kirimWA() {
    let sel = document.getElementById('customerSelect');
    let hp = document.getElementById('custHp').value;
    if (hp) {
        let clean = hp.replace(/[^0-9]/g, '');
        if (clean.startsWith('0')) clean = '62' + clean.substring(1);
        let total = document.getElementById('summaryTotal').textContent;
        let msg = `Halo, ini dari Trisaka Aircond.\nTotal tagihan: ${total}\nTerima kasih! 🧊`;
        window.open(`https://wa.me/${clean}?text=${encodeURIComponent(msg)}`, '_blank');
    } else {
        alert('Pilih customer dulu!');
    }
}
</script>
@endpush
@endsection