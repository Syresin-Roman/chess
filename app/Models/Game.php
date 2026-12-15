<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    public const RESULTS = ['1-0' => '1 : 0', '0-1' => '0 : 1', '1/2' => '½ : ½'];

    protected $fillable = ['tournament_id', 'round', 'board', 'white_id', 'black_id', 'result'];

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function white(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'white_id');
    }

    public function black(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'black_id');
    }

    public function getResultLabelAttribute(): string
    {
        if ($this->result === 'bye') {
            return 'бай (1)';
        }
        return $this->result ? (self::RESULTS[$this->result] ?? $this->result) : '—';
    }
}
