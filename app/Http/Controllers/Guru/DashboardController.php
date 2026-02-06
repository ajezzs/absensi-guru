<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $today = Carbon::today()->toDateString();

        $attendanceToday = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        $riwayat = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        return view('guru.dashboard', compact(
            'attendanceToday',
            'riwayat',
            'today'
        ));
    }
}
