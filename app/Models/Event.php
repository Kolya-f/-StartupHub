<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'type',
        'location',
        'meeting_link',
        'start_date',
        'end_date',
        'timezone',
        'cover_image',
        'status',
        'capacity',
        'price',
        'currency',
        'organizer_name',
        'organizer_email',
        'agenda',
        'featured',
        'views_count',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'price' => 'decimal:2',
        'agenda' => 'array',
        'featured' => 'boolean',
    ];

    // Спікери події
    public function speakers(): HasMany
    {
        return $this->hasMany(EventSpeaker::class);
    }

    // Реєстрації на подію
    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    // Кількість зареєстрованих
    public function getRegisteredCountAttribute(): int
    {
        return $this->registrations()->whereIn('status', ['pending', 'confirmed'])->count();
    }

    // Перевірка чи є вільні місця
    public function getHasAvailableSeatsAttribute(): bool
    {
        if (is_null($this->capacity)) {
            return true;
        }
        return $this->registered_count < $this->capacity;
    }

    // Перевірка чи подія майбутня
    public function getIsUpcomingAttribute(): bool
    {
        return $this->start_date > now();
    }

    // Перевірка чи подія триває
    public function getIsOngoingAttribute(): bool
    {
        return $this->start_date <= now() && $this->end_date >= now();
    }

    // Форматована ціна
    public function getFormattedPriceAttribute(): string
    {
        if ($this->price == 0) {
            return 'Free';
        }
        
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
        ];
        
        $symbol = $symbols[$this->currency] ?? $this->currency . ' ';
        return $symbol . number_format($this->price, 2);
    }

    // Автоматичне декодування JSON для agenda
    public function getAgendaAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return $value ?: [];
    }
    
    // Також додамо мутатор для збереження agenda
    public function setAgendaAttribute($value)
    {
        $this->attributes['agenda'] = is_array($value) ? json_encode($value) : $value;
    }
}
