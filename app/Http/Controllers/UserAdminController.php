<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserAdminController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return response()->json(User::latest()->get()->map(fn ($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'phone' => '-',
            'role' => $u->role,
            'active' => (bool) $u->active,
        ]));
    }

    public function toggleStatus(User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        abort_if($user->id === auth()->id(), 403, 'Tidak bisa mengubah status akun sendiri.');

        $user->update(['active' => ! $user->active]);

        return response()->json(['active' => (bool) $user->active]);
    }

    public function destroy(User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        abort_if($user->id === auth()->id(), 403, 'Tidak bisa menghapus akun sendiri.');

        $user->delete();

        return response()->json(['message' => 'Akun berhasil dihapus.']);
    }
}
