<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $totalGuru = User::where('role', 'guru')->count();

        $hadir = Attendance::where('date', $today)
                    ->where('status', 'hadir')
                    ->count();

        $terlambat = Attendance::where('date', $today)
                    ->where('status', 'terlambat')
                    ->count();

        $sudahAbsen = Attendance::where('date', $today)->count();

        $belumAbsen = $totalGuru - $sudahAbsen;

        return view('admin.dashboard', compact(
            'totalGuru',
            'hadir',
            'terlambat',
            'belumAbsen'
        ));
    }
}
