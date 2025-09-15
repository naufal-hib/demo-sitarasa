<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Role;
use App\Models\Village;
use App\Models\Group;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class UsersImport implements ToModel, WithHeadingRow, WithValidation
{
  public function model(array $row)
  {
    $village = Village::where('village_code', $row['village_code'])->first();
    $group = Group::where('group_code', $row['group_code'])->first();
    $role = Role::where('name', $row['role_name'])->first();

    if (!$village || !$group || !$role) {
      return null;
    }

    $user = User::create([
      'name' => $row['name'],
      'username' => $row['username'],
      'email' => $row['email'],
      'password' => Hash::make($row['password']),
      'village_id' => $village->id,
      'group_id' => $group->id,
      'email_verified_at' => now(),
    ]);

    $user->syncRoles([$role->id]);

    return $user;
  }

  public function rules(): array
  {
    return [
      'name' => 'required|string',
      'username' => 'required|unique:users,username',
      'email' => 'required|email|unique:users,email',
      'password' => 'required|min:8',
      'village_code' => 'required|exists:villages,village_code',
      'group_code' => 'required|exists:groups,group_code',
      'role_name' => 'required|exists:roles,name',
    ];
  }
}
