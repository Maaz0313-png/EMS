<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'order_id',
        'ticket_number',
        'qr_code',
        'status',
        'checked_in_at'
    ];

    protected $casts = [
        'checked_in_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($ticket) {
            $ticket->ticket_number = 'TK-' . strtoupper(Str::random(10));
            $ticket->qr_code = $ticket->generateQRCode();
        });
    }

    /**
     * Get the event that owns the ticket
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the user that owns the ticket
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order that owns the ticket
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Generate QR code for the ticket
     */
    private function generateQRCode(): string
    {
        return base64_encode(json_encode([
            'ticket_id' => $this->id,
            'ticket_number' => $this->ticket_number,
            'event_id' => $this->event_id,
            'user_id' => $this->user_id
        ]));
    }

    /**
     * Check if ticket is valid for check-in
     */
    public function canCheckIn(): bool
    {
        return $this->status === 'active' && is_null($this->checked_in_at);
    }

    /**
     * Check in the ticket
     */
    public function checkIn(): bool
    {
        if ($this->canCheckIn()) {
            $this->update([
                'checked_in_at' => now(),
                'status' => 'used'
            ]);
            return true;
        }
        return false;
    }
}
