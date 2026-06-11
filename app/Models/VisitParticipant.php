<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisitParticipant extends Model
{
    use HasUlids;

    protected $table = 'visit_participants';
    protected $fillable = [
        'id',
        'visit_id',
        'user_id',
        'companion_id',
    ];

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function companion(): BelongsTo
    {
        return $this->belongsTo(Companion::class);
    }

    public function visitMenus(): HasMany
    {
        return $this->hasMany(VisitMenu::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
