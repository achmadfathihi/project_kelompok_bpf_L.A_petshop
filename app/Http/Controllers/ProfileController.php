<?php

namespace App\Http\Controllers;

use App\Services\AvatarService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profil.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => ['required', 'regex:/^[0-9+]{8,20}$/', Rule::unique('users', 'phone')->ignore(auth()->id())],
            'address' => 'nullable|string|max:500',
        ]);

        auth()->user()->update($data);

        return back()->with('status', 'Profil diperbarui.');
    }

    public function avatar(Request $request, AvatarService $avatars)
    {
        $request->validate([
            'avatar' => [
                'bail', 'required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120',
                // batas atas mencegah gambar raksasa yang menghabiskan memori server saat diproses
                'dimensions:min_width=100,min_height=100,max_width=6000,max_height=6000',
            ],
        ], [
            'avatar.required'   => 'Pilih foto terlebih dahulu.',
            'avatar.uploaded'   => 'Foto gagal diunggah. Coba foto yang lebih kecil.',
            'avatar.image'      => 'File harus berupa gambar.',
            'avatar.mimes'      => 'Format foto harus JPG, PNG, atau WebP.',
            'avatar.max'        => 'Ukuran foto maksimal 5 MB.',
            'avatar.dimensions' => 'Ukuran foto minimal 100 x 100 piksel dan maksimal 6000 x 6000 piksel.',
        ]);

        $user = $request->user();

        try {
            $path = $avatars->store($request->file('avatar'));
        } catch (RuntimeException $e) {
            return back()->withErrors(['avatar' => $e->getMessage()]);
        }

        $old = $user->avatar;
        $user->forceFill(['avatar' => $path])->save();
        $avatars->delete($old);

        return back()->with('status', 'Foto profil diperbarui.');
    }

    public function destroyAvatar(Request $request, AvatarService $avatars)
    {
        $user = $request->user();
        $avatars->delete($user->avatar);
        $user->forceFill(['avatar' => null])->save();

        return back()->with('status', 'Foto profil dihapus.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        auth()->user()->forceFill(['password' => Hash::make($data['password'])])->save();

        return back()->with('status', 'Password diperbarui.');
    }
}