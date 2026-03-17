<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Tambahkan ini untuk enkripsi password

class AuthController extends Controller
{
    public function login(Request $request) {
        $credentials = $request->only('nik', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return response()->json(['message' => 'Login sukses', 'user' => Auth::user()]);
        }
        return response()->json(['message' => 'NIK atau Password salah'], 401);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Logout sukses']);
    }

    public function getUser() {
        return response()->json(Auth::user());
    }

    // --- FUNGSI BARU UNTUK UBAH PASSWORD ---
    public function changePassword(Request $request) {
        $user = Auth::user();

        // 1. Cek apakah password lama yang diketik sesuai dengan di database
        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['message' => 'Password lama tidak sesuai.'], 400);
        }

        // 2. Cek apakah password baru sama dengan konfirmasi
        if ($request->new_password !== $request->confirm_password) {
            return response()->json(['message' => 'Konfirmasi password baru tidak cocok.'], 400);
        }

        // 3. Simpan password baru ke database
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Password berhasil diubah!']);
    }
}