<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Tampilkan daftar user sederhana
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden - hanya admin yang dapat mengelola user');
        }

        $users = User::orderBy('id', 'asc')->paginate(20);

        return view('management.users.index', compact('users'));
    }

    // Form edit role
    public function edit(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden - hanya admin yang dapat mengelola user');
        }

        $roles = ['admin', 'petugas', 'staff'];

        return view('management.users.edit', compact('user', 'roles'));
    }

    // Update role
    public function update(Request $request, User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Forbidden - hanya admin yang dapat mengelola user');
        }

        $validated = $request->validate([
            'role' => 'required|string|in:admin,petugas,staff',
        ]);

        $user->role = $validated['role'];
        $user->save();

        return redirect()->route('management.users.index')->with('success', 'Role user berhasil diperbarui');
    }
}
