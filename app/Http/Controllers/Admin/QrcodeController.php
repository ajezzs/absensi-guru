<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Models\Qrcode;
use Carbon\Carbon;

class QrcodeController extends Controller
{
    public function index()
    {
        // hapus qr lama
        Qrcode::where('expired_at', '<', now())->delete();

        // buat token baru
        $token = Str::random(40);

        $qrcode = Qrcode::create([
            'token' => $token,
            'expired_at' => Carbon::now()->addMinutes(10),
        ]);

        return view('admin.qrcode', compact('qrcode'));
    }
}
