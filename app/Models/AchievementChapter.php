<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AchievementChapter extends Model
{
  protected $fillable = [
    'type',
    'name',
    'total_pages'
  ];
}
