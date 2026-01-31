<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'bio',
        'website',
        'location',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin' => 'boolean',
    ];

    // Отношения
    
    // Обсуждения пользователя
    public function discussions()
    {
        return $this->hasMany(Discussion::class);
    }
    
    // Ответы пользователя
    public function replies()
    {
        return $this->hasMany(Reply::class);
    }
    
    // Сообщения в чатах
    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class);
    }
    
    // Чаты, в которых участвует пользователь
    public function chatRooms()
    {
        return $this->belongsToMany(ChatRoom::class, 'chat_user')
                    ->withPivot('joined_at', 'last_seen', 'is_admin', 'is_muted', 'is_banned')
                    ->withTimestamps();
    }
    
    // Стартапы пользователя
    public function startups()
    {
        return $this->hasMany(Startup::class);
    }
    
    // Статьи пользователя
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
    
    // Комментарии пользователя
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    
    // Лайки пользователя
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
    
    // Закладки пользователя
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }
}
