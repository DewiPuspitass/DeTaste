<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasUlids;

    protected $table = 'menus';
    protected $fillable = [
        'place_id',
        'name',
        'description',
        'photo',
    ];

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function visitMenus(): HasMany
    {
        return $this->hasMany(VisitMenu::class);
    }
}
