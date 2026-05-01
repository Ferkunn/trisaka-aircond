<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceReminder;
use Carbon\Carbon;

class MaintenanceController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $overdue = MaintenanceReminder::with(['customer', 'transaksi'])
            ->where('status', 'pending')
            ->where('tanggal_reminder', '<', $today)
            ->orderBy('tanggal_reminder')
            ->get();

        $segera = MaintenanceReminder::with(['customer', 'transaksi'])
            ->where('status', 'pending')
            ->whereBetween('tanggal_reminder', [$today, $today->copy()->addDays(7)])
            ->orderBy('tanggal_reminder')
            ->get();

        $mendatang = MaintenanceReminder::with(['customer', 'transaksi'])
            ->where('status', 'pending')
            ->where('tanggal_reminder', '>', $today->copy()->addDays(7))
            ->orderBy('tanggal_reminder')
            ->get();

        return view('maintenance.index', compact('overdue', 'segera', 'mendatang'));
    }

    public function markDone(MaintenanceReminder $reminder)
    {
        $reminder->update(['status' => 'done']);
        return redirect()->back()->with('success', 'Reminder ditandai selesai');
    }

    public function markNotified(MaintenanceReminder $reminder)
    {
        $reminder->update(['status' => 'notified']);
        return redirect()->back()->with('success', 'Customer sudah dinotifikasi');
    }
}