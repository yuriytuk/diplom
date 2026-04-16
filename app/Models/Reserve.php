<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Reserve extends Model
{
    use HasFactory;

    protected $table = 'reserve';

    protected $fillable = [
        'user_id',
        'film_session_id',
        'seat_id',
        'price',
        'status',
        'ticket_code',
        'reserved_at',
        'expires_at'
    ];

    protected $casts = [
        'reserved_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'reserved',
    ];

    // Константы для времени бронирования (в минутах)
    const RESERVE_EXPIRATION_MINUTES = 1; // Бронь истекает через 1 минуту если не подтверждена

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function session()
    {
        return $this->belongsTo(FilmSession::class, 'film_session_id');
    }

    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    public function scopeReserved($query)
    {
        return $query->where('status', 'reserved');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeUsed($query)
    {
        return $query->where('status', 'used');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['reserved', 'confirmed'])
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'reserved')
            ->where('expires_at', '<', now());
    }

    // Методы для изменения статуса
    public function confirm()
    {
        $this->update([
            'status' => 'confirmed',
            'expires_at' => $this->session->start_time // Бронь действует до начала сеанса
        ]);
    }

    public function cancel()
    {
        $this->update(['status' => 'cancelled']);
    }

    public function markAsUsed()
    {
        $this->update(['status' => 'used']);
    }

    public function expire()
    {
        if ($this->status === 'reserved') {
            $this->update(['status' => 'cancelled']);
        }
    }

    // Проверка, активна ли бронь
    public function isActive()
    {
        if (!in_array($this->status, ['reserved', 'confirmed'])) {
            return false;
        }
        
        if ($this->expires_at && $this->expires_at <= now()) {
            return false;
        }
        
        return true;
    }

    // Проверка, истекла ли бронь
    public function isExpired()
    {
        return $this->status === 'reserved' 
            && $this->expires_at 
            && $this->expires_at <= now();
    }

    // Автоматическая установка времени при создании
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reserve) {
            if (empty($reserve->ticket_code)) {
                $reserve->ticket_code = self::generateTicketCode();
            }
            
            if (empty($reserve->reserved_at)) {
                $reserve->reserved_at = now();
            }
            
            if (empty($reserve->expires_at) && $reserve->status === 'reserved') {
                // Бронь истекает через RESERVE_EXPIRATION_MINUTES минут
                $reserve->expires_at = now()->addMinutes(self::RESERVE_EXPIRATION_MINUTES);
            }
        });
    }

    // Генерация уникального кода билета
    public static function generateTicketCode()
    {
        do {
            $code = 'TKT' . strtoupper(Str::random(8));
        } while (self::where('ticket_code', $code)->exists());

        return $code;
    }

    // Получить информацию о бронировании для отображения
    public function getReserveInfo()
    {
        return [
            'film_title' => $this->session->film->title,
            'hall_title' => $this->session->hall->title_hall,
            'start_time' => $this->session->start_time,
            'seat_info' => $this->seat->getSeatIdentifier(),
            'price' => $this->price,
            'status' => $this->status,
            'ticket_code' => $this->ticket_code,
            'reserved_at' => $this->reserved_at,
            'expires_at' => $this->expires_at,
            'is_expired' => $this->isExpired()
        ];
    }
}