<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Laratrust\Traits\HasRolesAndPermissions;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
  /** @use HasFactory<\Database\Factories\UserFactory> */
  use HasFactory, Notifiable;
  use HasRolesAndPermissions;

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'name',
    'username',
    'email',
    'password',
    'group_id',
    'village_id',
    'email_verified_at',
    'avatar_id',
  ];

  /**
   * The attributes that should be hidden for serialization.
   *
   * @var array<int, string>
   */
  protected $hidden = [
    'password',
    'remember_token',
  ];

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      'email_verified_at' => 'datetime',
      'password' => 'hashed',
    ];
  }

  public function group(): BelongsTo
  {
    return $this->belongsTo(Group::class);
  }

  public function village(): BelongsTo
  {
    return $this->belongsTo(Village::class);
  }

  /**
   * Get avatar URL for user
   */
  public function getAvatarUrl(): string
  {
    $avatarId = $this->avatar_id ?? 1;
    $maxAvatars = 16; // Jumlah total avatar yang tersedia

    // Pastikan avatar_id dalam range yang valid
    $avatarId = max(1, min($avatarId, $maxAvatars));

    return asset("img/avatars/avatar-{$avatarId}.png");
  }

  /**
   * Get role badge class based on role
   */
  public function getRoleBadgeClass(): string
  {
    if ($this->roles->pluck('name')->contains('superadmin')) {
      return 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300';
    } elseif ($this->roles->pluck('name')->contains('admindaerah')) {
      return 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300';
    } elseif ($this->roles->pluck('name')->contains('admindesa')) {
      return 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300';
    } elseif ($this->roles->pluck('name')->contains('adminkelompok')) {
      return 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300';
    } else {
      return 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
    }
  }

  /**
   * Get formatted role name for display
   */
  public function getRoleDisplayName(): string
  {
    $roleName = $this->roles->first()->name ?? 'user';

    $displayNames = [
      'superadmin' => 'Super Admin',
      'admindaerah' => 'Admin Daerah',
      'admindesa' => 'Admin Desa',
      'adminkelompok' => 'Admin Kelompok',
      'user' => 'User',
    ];

    return $displayNames[$roleName] ?? ucfirst($roleName);
  }
}
