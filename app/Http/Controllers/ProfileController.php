<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'in:laki,perempuan'],
            'dob' => ['nullable', 'date'],
        ]);

        $request->user()->update($data);

        return response()->json([
            'message' => 'Profil diperbarui.',
            'user' => [
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'phone' => $request->user()->phone,
                'role' => $request->user()->role,
            ],
        ]);
    }

    public function updateAddress(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'detail' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'zip' => ['required', 'string', 'max:10'],
        ]);

        $request->user()->update([
            'address_label' => $data['label'],
            'address_detail' => $data['detail'],
            'address_city' => $data['city'],
            'address_zip' => $data['zip'],
        ]);

        return response()->json(['message' => 'Alamat diperbarui.']);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            return response()->json(['message' => 'Password lama salah.'], 422);
        }

        $request->user()->update([
            'password' => Hash::make($data['password']),
        ]);

        return response()->json(['message' => 'Password diperbarui.']);
    }
}
