<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    // Lihat semua karyawan
    public function index() {
        return response()->json(User::where('role', 'karyawan')->get());
    }

    // Tambah karyawan baru
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'karyawan'
        ]);

        return response()->json(['message' => 'Karyawan dibuat', 'data' => $user]);
    }

    // Hapus karyawan
    public function destroy($id) {
        $user = User::find($id);
        if($user) {
            $user->delete();
            return response()->json(['message' => 'Karyawan dihapus']);
        }
        return response()->json(['message' => 'User tidak ditemukan'], 404);
    }
    
    // (Opsional) Edit bisa ditambahkan jika perlu
}