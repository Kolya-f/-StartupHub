<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventSpeaker extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'title',
        'company',
        'bio',
        'photo',
        'linkedin',
        'twitter',
        'order_column',
    ];

    protected $table = 'event_speakers';

    // Подія спікера
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    // Сортування за order_column
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_column');
    }
}
