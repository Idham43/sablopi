<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Penting untuk fungsi ganti password
use Illuminate\Validation\ValidationException; // Penting untuk validasi ganti password
use App\Models\User; // Pastikan model User diimpor jika diperlukan (meskipun Auth::user() sudah cukup)
use App\Models\Order; // Tetap digunakan untuk mengambil riwayat

class UserController extends Controller
{
    /**
     * Tampilkan halaman profil pengguna yang sedang login.
     * Mengirimkan data user ke view.
     *
     * @return \Illuminate\View\View
     */
    public function profil()
    {
        // Karena kita sudah memindahkan profil.blade.php ke resources/views/profile/profil.blade.php
        return view('profile.profil', [
            'user' => Auth::user()
        ]);
    }

    /**
     * Memperbarui data profil pengguna.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        // VALIDASI UNTUK FIELD PROFIL
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'alamat'    => 'nullable|string|max:255', // Memastikan field 'alamat' valid
            'telepon'   => 'required|string|max:20',   // Memastikan field 'telepon' valid
            // Jika Anda ingin mengizinkan update email, tambahkan di sini:
            // 'email'     => 'required|string|email|max:255|unique:users,email,' . $user->id,
            // Perhatikan 'unique:users,email,' . $user->id untuk mengabaikan email user itu sendiri
        ]);

        $user->update($validated);

        return redirect()->route('profil')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Tampilkan formulir untuk mengubah password.
     *
     * @return \Illuminate\View\View
     */
    public function editPassword()
    {
        // View ini akan berada di resources/views/profile/edit-password.blade.php
        return view('profile.edit-password'); 
    }

    /**
     * Update password pengguna.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        // Verifikasi password saat ini
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Password saat ini salah.'],
            ]);
        }

        // Update password baru
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil diperbarui!');
    }

    /**
     * Menampilkan riwayat pesanan pengguna.
     *
     * @return \Illuminate\View\View
     */
    public function riwayat()
    {
        // Ambil semua pesanan milik user yang sedang login
        // Urutkan dari yang paling baru
        // Gunakan with('items') agar efisien (asumsi Order memiliki relasi 'items')
        $orders = Auth::user()->orders()->with('items')->latest()->get();

        return view('pages.riwayat', compact('orders'));
    }
}