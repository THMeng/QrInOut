<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'telegram_bot_token',
        'telegram_chat_id',
        'telegram_enabled',
    ];

    protected $hidden = [
        'telegram_bot_token',
    ];

    protected function casts(): array
    {
        return [
            'telegram_enabled' => 'boolean',
        ];
    }

    /**
     * Route model binding uses the slug (e.g. /c/acme-shop/checkin) instead of
     * the numeric id, so the shared organization QR code encodes a readable URL.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'staff');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
