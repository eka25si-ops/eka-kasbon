<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => 'Foto wajib dipilih.',
            'image'    => 'File harus berupa gambar.',
            'mimes'    => 'Format harus jpg, jpeg, png, atau webp.',
            'max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();

        // hapus foto lama supaya storage tidak menumpuk
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        // simpan file ke storage/app/public/profile, path-nya disimpan ke database
        $user->photo = $request->file('photo')->store('profile', 'public');
        $user->save();

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
