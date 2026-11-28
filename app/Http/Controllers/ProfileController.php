<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user()->load('siswa');

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $rules = [
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
        ];
        if ($user->isSiswa()) {
            $rules += [
                'rayon' => 'required|string|max:50',
                'rombel' => 'required|string|max:50',
                'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
                'golongan_darah' => ['nullable', Rule::in(['A', 'B', 'AB', 'O'])],
            ];
        }
        $data = $request->validate($rules);

        DB::transaction(function () use ($user, $data) {
            $user->update(['name' => $data['name'], 'email' => $data['email']]);

            if ($user->isSiswa() && $user->siswa) {
                $user->siswa->update(collect($data)->only(['rayon', 'rombel', 'jenis_kelamin', 'golongan_darah'])->all());
            }
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|current_password',
            'password' => 'required|min:6|confirmed',
        ], ['password_lama.current_password' => 'Password lama tidak sesuai.']);

        $request->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}
