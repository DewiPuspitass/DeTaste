<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Companion extends Model
{
    use HasUlids;

    protected $table = 'companions';
    protected $fillable = [
        'user_id',
        'name',
        'notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function visitParticipants(): HasMany
    {
        return $this->hasMany(VisitParticipant::class);
    }
}
