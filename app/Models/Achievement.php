<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
  protected $fillable = [
    'generation_id',
    'type',
    'chapter',
    'total_pages',
    'completed_pages',
    'percentage'
  ];

  public function generation()
  {
    return $this->belongsTo(Generation::class);
  }
}
