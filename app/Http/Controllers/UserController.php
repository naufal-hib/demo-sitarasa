<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Village;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use App\Imports\UsersImport;

class UserController extends Controller
{
  /**
   * Display a listing of users with server-side filtering
   */
  public function index(Request $request)
  {
    // Build query with eager loading
    $query = User::with(['roles', 'group', 'village']);

    // Server-side search by name or username
    if ($request->filled('search')) {
      $search = $request->search;
      $query->where(function ($q) use ($search) {
        $q->where('name', 'like', "%{$search}%")
          ->orWhere('username', 'like', "%{$search}%")
          ->orWhere('email', 'like', "%{$search}%");
      });
    }

    // Filter by village
    if ($request->filled('village_id')) {
      $query->where('village_id', $request->village_id);
    }

    // Filter by group
    if ($request->filled('group_id')) {
      $query->where('group_id', $request->group_id);
    }

    // Filter by role
    if ($request->filled('role')) {
      $query->whereHas('roles', function ($q) use ($request) {
        $q->where('name', $request->role);
      });
    }

    // Sorting
    $sortBy = $request->get('sort_by', 'created_at');
    $sortOrder = $request->get('sort_order', 'desc');
    $query->orderBy($sortBy, $sortOrder);

    // Dynamic pagination
    $perPage = $request->get('per_page', 10);
    $users = $query->paginate($perPage)->appends($request->query());

    // Cache villages, groups, and roles for filters
    $villages = Cache::remember('villages_list', 3600, function () {
      return Village::orderBy('village')->get();
    });

    $groups = Cache::remember('groups_list', 3600, function () {
      return Group::with('village')->orderBy('group')->get();
    });

    $roles = Cache::remember('roles_list', 3600, function () {
      return Role::orderBy('name')->get();
    });

    return view('masterdata.users.index', compact('users', 'villages', 'groups', 'roles'));
  }

  /**
   * Show the form for creating a new user
   */
  public function create()
  {
    $roles = Role::all();
    $villages = Village::all();
    $groups = Group::all();

    return view('masterdata.users.create', compact('roles', 'villages', 'groups'));
  }

  /**
   * Store a newly created user
   */
  public function store(Request $request)
  {
    $request->validate([
      'name' => ['required', 'string', 'max:255'],
      'username' => ['required', 'string', 'max:255', 'unique:users'],
      'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
      'password' => ['required', 'confirmed', Password::defaults()],
      'group_id' => ['required', 'exists:groups,id'],
      'village_id' => ['required', 'exists:villages,id'],
      'role' => ['required', 'exists:roles,id'], // Changed from roles array to single role
    ]);

    $user = User::create([
      'name' => $request->name,
      'username' => $request->username,
      'email' => $request->email,
      'password' => Hash::make($request->password),
      'group_id' => $request->group_id,
      'village_id' => $request->village_id,
      'email_verified_at' => now(),
    ]);

    // Sync single role
    $user->syncRoles([$request->role]);

    // Clear cache
    Cache::forget('villages_list');
    Cache::forget('groups_list');

    return redirect()->route('users.index')
      ->with('success', 'User berhasil dibuat');
  }

  /**
   * Show the form for editing user
   */
  public function edit(User $user)
  {
    $roles = Role::all();
    $groups = Group::all();
    $villages = Village::all();

    return view('masterdata.users.edit', compact('user', 'roles', 'groups', 'villages'));
  }

  /**
   * Update user
   */
  public function update(Request $request, User $user)
  {
    $request->validate([
      'name' => ['required', 'string', 'max:255'],
      'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
      'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
      'password' => ['nullable', 'confirmed', Password::defaults()],
      'group_id' => ['required', 'exists:groups,id'],
      'village_id' => ['required', 'exists:villages,id'],
      'role' => ['required', 'exists:roles,id'], // Changed from roles array to single role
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

    // Sync single role
    $user->syncRoles([$request->role]);

    return redirect()->route('users.index')
      ->with('success', 'User berhasil diperbarui');
  }

  /**
   * Delete user
   */
  public function destroy(User $user)
  {
    // Prevent deleting own account
    if ($user->id === auth()->id()) {
      return redirect()->route('users.index')
        ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri');
    }

    $user->delete();

    return redirect()->route('users.index')
      ->with('success', 'User berhasil dihapus');
  }

  /**
   * Bulk delete users
   */
  public function bulkDestroy(Request $request)
  {
    $request->validate([
      'user_ids' => 'required|array',
      'user_ids.*' => 'exists:users,id'
    ]);

    // Filter out current user ID
    $userIds = array_filter($request->user_ids, function ($id) {
      return $id != auth()->id();
    });

    User::whereIn('id', $userIds)->delete();

    return redirect()->route('users.index')
      ->with('success', count($userIds) . ' user berhasil dihapus');
  }

  /**
   * Export users to Excel
   */
  public function export(Request $request)
  {
    return Excel::download(new UsersExport($request->all()), 'users-' . date('Y-m-d') . '.xlsx');
  }

  /**
   * Import users from Excel
   */
  public function import(Request $request)
  {
    $request->validate([
      'file' => 'required|mimes:xlsx,xls,csv|max:2048'
    ]);

    try {
      Excel::import(new UsersImport, $request->file('file'));

      // Clear cache after import
      Cache::forget('villages_list');
      Cache::forget('groups_list');

      return redirect()->route('users.index')
        ->with('success', 'Users berhasil diimport');
    } catch (\Exception $e) {
      return redirect()->route('users.index')
        ->with('error', 'Error importing users: ' . $e->getMessage());
    }
  }

  /**
   * Download import template
   */
  public function downloadTemplate()
  {
    $headers = [
      'name',
      'username',
      'email',
      'password',
      'village_code',
      'group_code',
      'role_name'
    ];

    $data = [
      [
        'John Doe',
        'johndoe',
        'john@example.com',
        'password123',
        'DS01', // village_code
        'KL01', // group_code
        'user'  // role name
      ]
    ];

    return Excel::download(new \App\Exports\UserTemplateExport($headers, $data), 'user-import-template.xlsx');
  }

  /**
   * Get groups by village (AJAX)
   */
  public function getGroupsByVillage($villageId)
  {
    $groups = Group::where('village_id', $villageId)
      ->orderBy('group')
      ->get(['id', 'group']);

    return response()->json($groups);
  }
}
