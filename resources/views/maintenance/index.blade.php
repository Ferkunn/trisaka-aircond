@extends('layouts.admin')
@section('page-title', 'Maintenance Kontrak')
@section('page-subtitle', ($overdue->count() + $segera->count() + $mendatang->count()) . ' kontrak maintenance')

@section('content')
{{-- OVERDUE --}}
<div class="card">
    <div class="card-header">
        <h3>🔴 Overdue ({{ $overdue->count() }})</h3>
    </div>
    @forelse($overdue as $r)
        <div class="contract-card" style="border-left:4px solid #ef4444;">
            <div class="contract-header">
                <div>
                    <h4>{{ $r->customer->nama }}</h4>
                    <small>{{ $r->layanan_nama }}</small>
                </div>
                <span class="badge badge-danger">Overdue</span>
            </div>
            <div class="contract-stats">
                <span>📅 Terakhir: {{ $r->tanggal_terakhir->format('d/m/Y') }}</span>
                <span>⚠️ Jatuh tempo: {{ $r->tanggal_reminder->format('d/m/Y') }}</span>
            </div>
            <div class="flex" style="margin-top:8px;">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $r->customer->no_hp) }}?text={{ urlencode('Halo '.$r->customer->nama.', ini dari Trisaka Aircond. AC Anda sudah waktunya di-service/cuci ulang. Terakhir: '.$r->tanggal_terakhir->format('d/m/Y').'. Hubungi kami: wa.me/6282124223959') }}" target="_blank" class="btn btn-success btn-sm">📱 Kirim WA</a>
                <form action="{{ route('maintenance.notified', $r) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-warning btn-sm">Sudah Notif</button></form>
                <form action="{{ route('maintenance.done', $r) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-primary btn-sm">✅ Selesai</button></form>
            </div>
        </div>
    @empty
        <p style="color:var(--text-light);font-size:13px;text-align:center;padding:20px;">Tidak ada yang overdue ✅</p>
    @endforelse
</div>

{{-- SEGERA --}}
<div class="card">
    <div class="card-header">
        <h3>🟡 Segera ({{ $segera->count() }})</h3>
        <small style="color:var(--text-light);">7 hari ke depan</small>
    </div>
    @forelse($segera as $r)
        <div class="contract-card" style="border-left:4px solid #f59e0b;">
            <div class="contract-header">
                <div>
                    <h4>{{ $r->customer->nama }}</h4>
                    <small>{{ $r->layanan_nama }}</small>
                </div>
                <span class="badge badge-warning">Segera</span>
            </div>
            <div class="contract-stats">
                <span>📅 Terakhir: {{ $r->tanggal_terakhir->format('d/m/Y') }}</span>
                <span>🔔 Reminder: {{ $r->tanggal_reminder->format('d/m/Y') }}</span>
            </div>
            @php
                $daysLeft = now()->diffInDays($r->tanggal_reminder, false);
                $pct = max(0, min(100, 100 - ($daysLeft / 7 * 100)));
            @endphp
            <div class="progress-bar"><div class="fill orange" style="width:{{ $pct }}%"></div></div>
            <div class="flex" style="margin-top:8px;">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $r->customer->no_hp) }}?text={{ urlencode('Halo '.$r->customer->nama.', AC Anda sudah waktunya di-service ulang. Jadwalkan sekarang! wa.me/6282124223959') }}" target="_blank" class="btn btn-success btn-sm">📱 Kirim WA</a>
                <form action="{{ route('maintenance.done', $r) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-primary btn-sm">✅ Selesai</button></form>
            </div>
        </div>
    @empty
        <p style="color:var(--text-light);font-size:13px;text-align:center;padding:20px;">Tidak ada reminder segera</p>
    @endforelse
</div>

{{-- MENDATANG --}}
<div class="card">
    <div class="card-header">
        <h3>🟢 Mendatang ({{ $mendatang->count() }})</h3>
    </div>
    <table>
        <thead><tr><th>Customer</th><th>Layanan</th><th>Terakhir</th><th>Reminder</th><th>Status</th></tr></thead>
        <tbody>
            @foreach($mendatang as $r)
            <tr>
                <td style="font-weight:600;">{{ $r->customer->nama }}</td>
                <td>{{ $r->layanan_nama }}</td>
                <td>{{ $r->tanggal_terakhir->format('d/m/Y') }}</td>
                <td>{{ $r->tanggal_reminder->format('d/m/Y') }}</td>
                <td><span class="badge badge-success">{{ ucfirst($r->status) }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection