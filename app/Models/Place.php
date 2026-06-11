<?php

namespace App\Models;

use App\Enum\PlaceCategoryEnum;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Place extends Model
{
    use HasUlids;

    protected $table = 'places';

    protected $fillable = [
        'name',
        'category',
        'address',
        'maps_url',
        'latitude',
        'longitude',
        'photo',
    ];

    protected $casts = [
        'category' => PlaceCategoryEnum::class,
    ];

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }
}
