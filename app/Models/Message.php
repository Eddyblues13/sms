<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'user_id',
        'recipient_number',
        'sender_name',
        'message_body',
        'status',
        'twilio_sid',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
