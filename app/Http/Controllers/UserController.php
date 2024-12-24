<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'permissions', 'group', 'village'])->paginate(10);
        $villages = \App\Models\Village::all();
        $groups = \App\Models\Group::all();

        return view('masterdata.users.index', compact('users', 'villages', 'groups'));
    }

    public function create()
    {
        $roles = Role::all();
        $permissions = Permission::all();
        $villages = \App\Models\Village::all();
        $groups = \App\Models\Group::all();

        return view('masterdata.users.create', compact('roles', 'permissions', 'villages', 'groups'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'group_id' => ['required', 'exists:groups,id'],
            'village_id' => ['required', 'exists:villages,id'],
            'roles' => ['required', 'array'],
            'permissions' => ['nullable', 'array'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'group_id' => $request->group_id,
            'village_id' => $request->village_id,
            'email_verified_at' => now(), // Tambahkan ini untuk verifikasi otomatis
        ]);

        $user->syncRoles($request->roles);
        if ($request->has('permissions')) {
            $user->syncPermissions($request->permissions);
        }

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dibuat');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $permissions = Permission::all();
        $groups = \App\Models\Group::all(); // Tambahkan ini
        $villages = \App\Models\Village::all(); // Tambahkan ini

        return view('masterdata.users.edit', compact('user', 'roles', 'permissions', 'groups', 'villages'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'group_id' => ['required', 'exists:groups,id'],
            'village_id' => ['required', 'exists:villages,id'],
            'roles' => ['required', 'array'],
            'permissions' => ['nullable', 'array'],
        ]);

        $userData = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'group_id' => $request->group_id,
            'village_id' => $request->village_id,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);
        $user->syncRoles($request->roles);

        if ($request->has('permissions')) {
            $user->syncPermissions($request->permissions);
        }

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus');
    }
}
