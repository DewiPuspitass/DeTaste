<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitMenu extends Model
{
    use HasUlids;

    protected $table = 'visit_menus';
    protected $fillable = [
        'visit_id',
        'menu_id',
        'participant_id',
        'price',
        'rating',
        'notes',
    ];

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function visitParticipant(): BelongsTo
    {
        return $this->belongsTo(VisitParticipant::class);
    }
}
