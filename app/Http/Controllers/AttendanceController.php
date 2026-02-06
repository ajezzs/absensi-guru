<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Qrcode;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function scan($token)
    {
        $qrcode = Qrcode::where('token', $token)
            ->where('expired_at', '>', now())
            ->first();

        if (!$qrcode) {
            abort(404, 'QR Code tidak valid atau sudah expired');
        }

        $user = auth()->user();

        if ($user->role !== 'guru') {
            abort(403);
        }

        $today = Carbon::today()->toDateString();

        $already = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->exists();

        if ($already) {
            return view('guru.absen-sukses', [
                'attendance' => Attendance::where('user_id', $user->id)
                    ->where('date', $today)
                    ->first()
            ]);
        }

        $checkInTime = Carbon::now()->format('H:i:s');

        $status = $checkInTime <= '07:00:00'
            ? 'hadir'
            : 'terlambat';

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'check_in' => $checkInTime,
            'status' => $status
        ]);

        return view('guru.absen-sukses', compact('attendance'));
    }
}
