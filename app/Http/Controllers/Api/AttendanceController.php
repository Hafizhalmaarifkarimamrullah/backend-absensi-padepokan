<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function clockIn() {
        $user = Auth::user();
        $today = Carbon::now()->toDateString();

        // Cek apakah sudah absen hari ini
        $cek = Attendance::where('user_id', $user->id)->where('date', $today)->first();
        if ($cek) {
            return response()->json(['message' => 'Sudah absen hari ini!'], 400);
        }

        Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'clock_in' => Carbon::now()->toTimeString(),
            'status' => 'Hadir'
        ]);

        return response()->json(['message' => 'Absen Masuk Berhasil!']);
    }

    // Admin melihat rekap
    public function index() {
        return response()->json(Attendance::with('user:id,name')->get()); // dengan nama user
    }
}