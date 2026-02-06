<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->tanggal ?? Carbon::today()->toDateString();

        $attendances = Attendance::with('user')
            ->where('date', $tanggal)
            ->orderBy('check_in')
            ->get();

        return view('admin.attendance', compact('attendances', 'tanggal'));
    }
}
