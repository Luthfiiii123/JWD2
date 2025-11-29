<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('admin.change-password-form'); // menampilkan form change password
    }

    public function update(Request $request)
    {
        $request->validate([ // validasi input
            'current_password' => 'required', // password lama wajib diisi
            'password' => 'required|string|min:8|confirmed', // password baru wajib diisi dan konfirmasi harus sesuai
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) { // cek apakah password lama sesuai
            return back()->withErrors(['current_password' => 'Password lama salah']); // kembalikan dengan error jika tidak sesuai
        }

        $user->password = Hash::make($request->password); // simpan password baru
        $user->save(); // simpan perubahan ke database

        return back()->with('success', 'Password berhasil diubah!'); // kembalikan dengan pesan sukses
    }
}
