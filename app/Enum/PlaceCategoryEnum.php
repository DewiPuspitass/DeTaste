<?php

namespace App\Enum;

enum PlaceCategoryEnum: string
{
    case RESTAURANT = 'restaurant';
    case CAFE = 'cafe';
    case STREET_FOOD = 'street_food';
    case PARK = 'park';
    case TOURIST_ATTRACTION = 'tourist_attribute';
    case ENTERTAINMENT = 'entertainment';
    case SHOPPING = 'shopping';
    case NATURE = 'nature';
    case OTHER = 'other';
}
