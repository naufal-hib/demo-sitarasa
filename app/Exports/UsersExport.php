<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, WithHeadings, WithMapping
{
  protected $filters;

  public function __construct($filters = [])
  {
    $this->filters = $filters;
  }

  public function query()
  {
    $query = User::with(['roles', 'village', 'group']);

    if (!empty($this->filters['search'])) {
      $search = $this->filters['search'];
      $query->where(function ($q) use ($search) {
        $q->where('name', 'like', "%{$search}%")
          ->orWhere('username', 'like', "%{$search}%")
          ->orWhere('email', 'like', "%{$search}%");
      });
    }

    if (!empty($this->filters['village_id'])) {
      $query->where('village_id', $this->filters['village_id']);
    }

    if (!empty($this->filters['group_id'])) {
      $query->where('group_id', $this->filters['group_id']);
    }

    if (!empty($this->filters['role'])) {
      $query->whereHas('roles', function ($q) {
        $q->where('name', $this->filters['role']);
      });
    }

    return $query;
  }

  public function headings(): array
  {
    return [
      'Name',
      'Username',
      'Email',
      'Village',
      'Group',
      'Role',
      'Email Verified',
      'Created At'
    ];
  }

  public function map($user): array
  {
    return [
      $user->name,
      $user->username,
      $user->email,
      $user->village->village ?? '-',
      $user->group->group ?? '-',
      $user->getRoleDisplayName(),
      $user->hasVerifiedEmail() ? 'Yes' : 'No',
      $user->created_at->format('Y-m-d H:i:s')
    ];
  }
}
