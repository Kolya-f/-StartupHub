<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'channel_id', 'user_id', 
        'is_private', 'is_active', 'max_participants'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function channel()
    {
        return $this->belongsTo(Channel::class);
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'chat_user')
                    ->withPivot('joined_at', 'last_seen', 'is_admin', 'is_muted', 'is_banned')
                    ->withTimestamps();
    }

    public function activeParticipants()
    {
        return $this->participants()
                    ->wherePivot('is_banned', false)
                    ->wherePivot('is_muted', false);
    }

    public function isParticipant($userId)
    {
        return $this->participants()->where('user_id', $userId)->exists();
    }

    public function addParticipant($userId, $isAdmin = false)
    {
        return $this->participants()->attach($userId, [
            'is_admin' => $isAdmin,
            'joined_at' => now()
        ]);
    }

    public function removeParticipant($userId)
    {
        return $this->participants()->detach($userId);
    }
}
