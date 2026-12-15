<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Player extends Model
{
    public const RANKS = ['б/р', '3', '2', '1', 'КМС', 'МС', 'ГМ'];

    protected $fillable = ['user_id', 'last_name', 'first_name', 'patronymic', 'birth_date', 'city', 'rating', 'rank'];

    protected $casts = ['birth_date' => 'date'];

    public function tournaments(): BelongsToMany
    {
        return $this->belongsToMany(Tournament::class, 'registrations')->withPivot('registered_at');
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->last_name.' '.$this->first_name.' '.$this->patronymic);
    }

    public function getShortNameAttribute(): string
    {
        return $this->last_name.' '.mb_substr($this->first_name, 0, 1).'.';
    }
}
