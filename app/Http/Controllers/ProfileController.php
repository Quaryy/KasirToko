<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('user.profile', [
            'user' => $request->user()
        ]);
    }

    public function edit(Request $request)
    {
        return view('user.profile-edit', [
            'user' => $request->user()
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => ['required', 'max:100'],
            'username' => ['required', 'max:100', 'unique:users,username,' . $user->id],
            'password_baru' => ['nullable', 'min:6', 'confirmed']
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
        ];

        // Jika user isi password baru
        if ($request->filled('password_baru')) {
            $data['password'] = bcrypt($request->password_baru);
        }

        $user->update($data);

        return redirect()->route('profile.show')->with('update', 'success');
    }
}
