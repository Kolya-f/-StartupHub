<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'name',
        'email',
        'company',
        'job_title',
        'questions',
        'status',
        'ticket_number',
        'confirmed_at',
        'attended_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
        'attended_at' => 'datetime',
    ];

    protected $table = 'event_registrations';

    // Подія реєстрації
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    // Користувач реєстрації
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Генерація номера квитка
    public static function generateTicketNumber(): string
    {
        do {
            $number = 'TICKET-' . strtoupper(substr(md5(uniqid()), 0, 8)) . '-' . date('Ymd');
        } while (self::where('ticket_number', $number)->exists());
        
        return $number;
    }

    // Підтвердити реєстрацію
    public function confirm(): void
    {
        $this->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
            'ticket_number' => $this->ticket_number ?? self::generateTicketNumber(),
        ]);
    }

    // Позначити як відвідано
    public function markAsAttended(): void
    {
        $this->update([
            'status' => 'attended',
            'attended_at' => now(),
        ]);
    }

    // Скасувати реєстрацію
    public function cancel(string $reason = null): void
    {
        $this->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
        ]);
    }
}
