<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'is_read'
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public static function notify($userId, $type, $title, $message)
    {
        self::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'is_read' => false
        ]);
    }
}
