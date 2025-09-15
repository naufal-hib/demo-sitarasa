<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportChat extends Model
{
    protected $fillable = [
        'user_id',
        'category',
        'title',
        'message',
        'answer',
        'answered_by',
        'answered_at',
        'is_visible'
    ];

    protected $casts = [
        'answered_at' => 'datetime',
        'is_visible' => 'boolean'
    ];

    /**
     * Get the user who created the chat
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who answered the chat
     */
    public function answeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'answered_by');
    }

    /**
     * Get status attribute
     */
    public function getStatusAttribute(): string
    {
        return $this->answer ? 'answered' : 'waiting';
    }

    /**
     * Get status text attribute
     */
    public function getStatusTextAttribute(): string
    {
        return $this->answer ? '✓ Sudah dijawab' : '⏳ Menunggu jawaban';
    }

    /**
     * Get user display info
     */
    public function getUserDisplayAttribute(): string
    {
        $name = $this->user->name;
        $role = $this->user->getRoleDisplayName();
        return "{$name} - {$role}";
    }

    /**
     * Scope for visible chats
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    /**
     * Scope by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get slot information for a category
     */
    public static function getSlotInfo($category)
    {
        $count = self::visible()->byCategory($category)->count();
        $max = 5;

        return [
            'used' => $count,
            'max' => $max,
            'available' => $max - $count
        ];
    }

    /**
     * Check if user can submit new chat
     */
    public static function canUserSubmit($userId, $category)
    {
        // Check if user already has unanswered chat in this category
        $hasUnanswered = self::where('user_id', $userId)
            ->where('category', $category)
            ->whereNull('answer')
            ->exists();

        if ($hasUnanswered) {
            return false;
        }

        // Check if slots are available
        $slotInfo = self::getSlotInfo($category);
        return $slotInfo['available'] > 0;
    }

    /**
     * Get category label
     */
    public function getCategoryLabelAttribute()
    {
        $labels = [
            'question' => 'Pertanyaan',
            'suggestion' => 'Usulan',
            'bug_report' => 'Laporan Bug'
        ];

        return $labels[$this->category] ?? $this->category;
    }
}
