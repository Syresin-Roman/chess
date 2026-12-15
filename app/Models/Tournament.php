<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    public const STATUSES = [
        'planned' => 'Запланирован',
        'registration' => 'Идёт регистрация',
        'ongoing' => 'Проходит',
        'finished' => 'Завершён',
    ];

    public const SYSTEMS = [
        'swiss' => 'Швейцарская система',
        'round_robin' => 'Круговая система',
    ];

    protected $fillable = [
        'title', 'city', 'venue', 'start_date', 'end_date', 'rounds_count',
        'current_round', 'time_control', 'system', 'status', 'description',
    ];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'current_round' => 'integer', 'rounds_count' => 'integer'];

    public function players(): BelongsToMany
    {
        return $this->belongsToMany(Player::class, 'registrations')->withPivot('registered_at');
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class)->orderBy('round')->orderBy('board');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getSystemLabelAttribute(): string
    {
        return self::SYSTEMS[$this->system] ?? $this->system;
    }
}
