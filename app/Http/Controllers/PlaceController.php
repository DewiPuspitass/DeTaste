<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function index(): JsonResponse
    {
        $places = Place::with('visits:id,place_id,overall_rating,user_id')
            ->whereRelation('visits', 'user_id', '=', auth()->id())
            ->get();

        $places->each(function ($place) {
            $place->visits->makeHidden(['place_id', 'user_id']);
        });

        return response()->json([
            'success' => true,
            'data' => $places,
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $place = Place::with('visits')
            ->whereRelation('visits', 'user_id', '=', auth()->id())
            ->where('id', '=', $id)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $place,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        Place::query()
            ->where('id', '=', $id)
            ->whereRelation('visits', 'user_id', '=', auth()->id())
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Place deleted successfully',
        ]);
    }
}
