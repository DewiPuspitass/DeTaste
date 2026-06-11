<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visit extends Model
{
    use HasUlids;

    protected $table = 'visits';
    protected $fillable = [
        'user_id',
        'place_id',
        'visit_date',
        'overall_rating',
        'notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function visitPhotos(): HasMany
    {
        return $this->hasMany(VisitPhoto::class);
    }

    public function visitParticipants(): HasMany
    {
        return $this->hasMany(VisitParticipant::class);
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
