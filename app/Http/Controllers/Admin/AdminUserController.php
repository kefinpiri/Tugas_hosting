<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role; // TAMBAH INI

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->get(); // PERBAIKI: tambah with('roles')
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all(); // TAMBAH: kirim data roles ke form
        return view('admin.user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required',
            'role'     => 'required', // TAMBAH validasi role
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password), // PERBAIKI: pakai bcrypt
        ]);

        $user->assignRole($request->role); // TAMBAH: assign role ke user

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        $roles = Role::all(); // TAMBAH: kirim data roles ke form edit
        return view('admin.user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required', // TAMBAH validasi role
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            // password hanya update kalau diisi
            'password' => $request->password
                ? bcrypt($request->password)  // PERBAIKI: pakai bcrypt
                : $user->password,
        ]);

        $user->syncRoles($request->role); // TAMBAH: update role user

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User berhasil dihapus');
    }
}
