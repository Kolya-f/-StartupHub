<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Podcast extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'excerpt',
        'category',
        'audio_url',
        'image_url',
        'duration',
        'episode_number',
        'host_name',
        'guest_name',
        'guest_title',
        'listens',
        'likes',
        'published_at',
        'is_featured',
        'is_trending',
        'tags'
    ];

    protected $casts = [
        'tags' => 'array',
        'published_at' => 'date',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean'
    ];

    public function getFormattedDurationAttribute()
    {
        $hours = floor($this->duration / 3600);
        $minutes = floor(($this->duration % 3600) / 60);
        
        if ($hours > 0) {
            return sprintf('%d:%02d:00', $hours, $minutes);
        }
        
        return sprintf('%d:00', $minutes);
    }

    public function incrementListens()
    {
        $this->timestamps = false;
        $this->increment('listens');
        $this->timestamps = true;
        $this->save();
    }
}
