<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GenerusDeletionLog extends Model
{
  use HasFactory;

  protected $fillable = [
    'generation_id',
    'pengajuan_id',
    'action',
    'reason',
    'reason_detail',
    'performed_by',
    'performed_at',
    'additional_notes'
  ];

  protected $casts = [
    'performed_at' => 'datetime'
  ];

  protected static function boot()
  {
    parent::boot();

    static::creating(function ($model) {
      if (!$model->performed_at) {
        $model->performed_at = now();
      }
    });
  }

  /**
   * Relationship to Generation
   */
  public function generation()
  {
    return $this->belongsTo(Generation::class)->withTrashed(); // Include soft deleted
  }

  /**
   * Relationship to PengajuanUpdate
   */
  public function pengajuan()
  {
    return $this->belongsTo(PengajuanUpdate::class, 'pengajuan_id');
  }

  /**
   * Relationship to User who performed the action
   */
  public function performedBy()
  {
    return $this->belongsTo(User::class, 'performed_by');
  }

  /**
   * Get formatted action label
   */
  public function getActionLabelAttribute()
  {
    $labels = [
      'deleted' => 'Dihapus',
      'restored' => 'Dipulihkan',
      'force_deleted' => 'Dihapus Permanen'
    ];

    return $labels[$this->action] ?? $this->action;
  }

  /**
   * Get full reason including detail
   */
  public function getFullReasonAttribute()
  {
    $reason = $this->reason;

    if ($this->reason_detail) {
      $reason .= ': ' . $this->reason_detail;
    }

    return $reason;
  }

  /**
   * Scope for specific actions
   */
  public function scopeOfAction($query, $action)
  {
    return $query->where('action', $action);
  }

  /**
   * Scope for recent logs
   */
  public function scopeRecent($query, $days = 30)
  {
    return $query->where('performed_at', '>=', now()->subDays($days));
  }
}
