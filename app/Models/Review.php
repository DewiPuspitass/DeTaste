<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasUlids;
    protected $fillable = [
        'visit_id',
        'participant_id',
        'rating',
        'comment',
    ];

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function visitParticipant(): BelongsTo
    {
        return $this->belongsTo(VisitParticipant::class);
    }
}
