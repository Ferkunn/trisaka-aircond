@extends('layouts.admin')
@section('page-title', 'Jadwal Teknisi')
@section('page-subtitle', $jadwalSelected->count() . ' job terjadwal')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="tabs">
            <span class="tab {{ !request('filter') ? 'active' : '' }}" onclick="window.location='{{ route('jadwal.index', ['date'=>$selectedDate,'bulan'=>$bulan,'tahun'=>$tahun]) }}'">Semua</span>
            <span class="tab" style="color:#22c55e; --gold:transparent;">Selesai</span>
            <span class="tab" style="color:#22c55e;">Proses</span>
            <span class="tab" style="color:#f59e0b;">Pending</span>
        </div>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalBooking').classList.add('show')">+ Tambah Jadwal</button>
    </div>

    {{-- KALENDER MINI --}}
    <div style="display:flex;gap:8px;margin-bottom:16px;align-items:center;">
        <a href="{{ route('jadwal.index', ['bulan' => $bulan==1?12:$bulan-1, 'tahun' => $bulan==1?$tahun-1:$tahun]) }}" class="btn-icon">◀</a>
        <strong style="font-size:14px;">{{ \Carbon\Carbon::create($tahun, $bulan, 1)->format('F Y') }}</strong>
        <a href="{{ route('jadwal.index', ['bulan' => $bulan==12?1:$bulan+1, 'tahun' => $bulan==12?$tahun+1:$tahun]) }}" class="btn-icon">▶</a>
    </div>

    @php
        $startOfMonth = \Carbon\Carbon::create($tahun, $bulan, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $startDay = $startOfMonth->dayOfWeekIso;
        $daysInMonth = $endOfMonth->day;
    @endphp
    <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px;margin-bottom:20px;">
        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $h)
            <div style="text-align:center;font-size:11px;font-weight:600;color:var(--text-light);padding:4px;">{{ $h }}</div>
        @endforeach
        @for($i = 1; $i < $startDay; $i++)
            <div></div>
        @endfor
        @for($d = 1; $d <= $daysInMonth; $d++)
            @php
                $dateStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $d);
                $count = isset($jadwalPerTanggal[$dateStr]) ? $jadwalPerTanggal[$dateStr]->count() : 0;
                $isSelected = $dateStr == $selectedDate;
                $isToday = $dateStr == now()->format('Y-m-d');
            @endphp
            <a href="{{ route('jadwal.index', ['bulan'=>$bulan,'tahun'=>$tahun,'date'=>$dateStr]) }}"
               style="text-align:center;padding:6px 2px;border-radius:8px;text-decoration:none;font-size:12px;font-weight:{{ $isSelected ? '700' : '400' }};
               background:{{ $isSelected ? 'var(--accent)' : ($isToday ? '#dbeafe' : 'transparent') }};
               color:{{ $isSelected ? 'white' : 'var(--text)' }};">
                {{ $d }}
                @if($count > 0)
                    <div style="width:6px;height:6px;border-radius:50%;background:{{ $isSelected ? 'white' : ($count>=3?'#ef4444':'var(--accent)') }};margin:2px auto 0;"></div>
                @endif
            </a>
        @endfor
    </div>

    {{-- JADWAL DETAIL --}}
    <h3 style="margin-bottom:12px;">📅 {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</h3>
    @forelse($jadwalSelected as $j)
        <div class="schedule-item">
            <div class="schedule-time">
                <div class="time">{{ $j->jam ? \Carbon\Carbon::parse($j->jam)->format('H.i') : '--' }}</div>
                <div class="period">WIB</div>
            </div>
            <div class="schedule-divider {{ $j->status=='selesai' ? 'green' : ($j->status=='dikerjakan' ? '' : 'orange') }}"></div>
            <div class="schedule-detail" style="flex:1;">
                <div class="name">{{ $j->customer->nama ?? '-' }}</div>
                <div class="desc">{{ $j->layanan_nama }}</div>
                @if($j->catatan)<div class="loc">📍 {{ $j->catatan }}</div>@endif
            </div>
            <div class="schedule-badge" style="display:flex;flex-direction:column;align-items:end;gap:6px;">
                <span class="badge {{ $j->status=='selesai' ? 'badge-success' : ($j->status=='dikerjakan' ? 'badge-info' : 'badge-warning') }}">{{ $j->status }}</span>
                @if($j->teknisi)
                    <div class="tech-avatar" title="{{ $j->teknisi->nama }}">{{ strtoupper(substr($j->teknisi->nama, 0, 2)) }}</div>
                @endif
                <div style="display:flex;gap:4px;">
                    <form action="{{ route('jadwal.updateStatus', $j) }}" method="POST" style="display:inline;">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" style="padding:3px;font-size:11px;border:1px solid var(--border);border-radius:4px;">
                            <option value="booking" {{ $j->status=='booking'?'selected':'' }}>Booking</option>
                            <option value="dikerjakan" {{ $j->status=='dikerjakan'?'selected':'' }}>Proses</option>
                            <option value="selesai" {{ $j->status=='selesai'?'selected':'' }}>Selesai</option>
                            <option value="batal" {{ $j->status=='batal'?'selected':'' }}>Batal</option>
                        </select>
                    </form>
                    <form action="{{ route('jadwal.destroy', $j) }}" method="POST" onsubmit="return confirm('Hapus?')">
                        @csrf @method('DELETE')
                        <button class="btn-icon" style="color:#ef4444;font-size:11px;">✕</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p style="color:var(--text-light);font-size:13px;text-align:center;padding:30px;">Tidak ada jadwal di tanggal ini</p>
    @endforelse
</div>

{{-- MODAL BOOKING --}}
<div class="modal-overlay" id="modalBooking">
    <div class="modal-box">
        <h3>📅 Tambah Jadwal Baru</h3>
        <form action="{{ route('jadwal.store') }}" method="POST">
            @csrf
            <div class="form-group"><label>Customer</label>
                <select name="customer_id" required>
                    <option value="">-- Pilih --</option>
                    @foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->nama }}</option>@endforeach
                </select>
            </div>
            <div class="form-group"><label>Layanan</label>
                <select name="layanan_nama" required>
                    <option value="">-- Pilih --</option>
                    @foreach($layanans as $l)<option value="{{ $l->nama_layanan }}">{{ $l->nama_layanan }}</option>@endforeach
                </select>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Tanggal</label><input type="date" name="tanggal" value="{{ $selectedDate }}" required></div>
                <div class="form-group"><label>Jam</label><input type="time" name="jam" value="09:00"></div>
            </div>
            <div class="form-group"><label>Teknisi</label>
                <select name="teknisi_id">
                    <option value="">-- Pilih --</option>
                    @foreach($teknisis as $t)<option value="{{ $t->id }}">{{ $t->nama }}</option>@endforeach
                </select>
            </div>
            <div class="form-group"><label>Catatan</label><textarea name="catatan" rows="2" placeholder="Alamat / catatan..."></textarea></div>
            <div class="flex">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalBooking').classList.remove('show')">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex:1;">📅 Buat Booking</button>
            </div>
        </form>
    </div>
</div>
@endsection