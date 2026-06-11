<?php

namespace App\Http\Controllers;

use App\Http\Helpers\StoreVisitHelper;
use App\Http\Requests\StoreVisitRequest;
use App\Http\Requests\UpdateVisitRequest;
use App\Models\Menu;
use App\Models\Place;
use App\Models\Visit;
use App\Models\VisitMenu;
use App\Models\VisitParticipant;
use App\Models\VisitPhoto;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class VisitController extends Controller
{
    use StoreVisitHelper;
    /**
     * @throws Throwable
     */
    public function store(StoreVisitRequest $request): JsonResponse
    {
        $userId = auth()->id();

        try {
            DB::beginTransaction();
            if (is_null($place = Place::query()->where('id', '=', $request->input('place.id'))->first())) {
                $placeData = $request->input('place');
                $place = Place::query()->create([
                    'name' => $placeData['name'],
                    'category' => $placeData['category'],
                    'address' => $placeData['address'],
                    'maps_url' => $placeData['maps_url'],
                    'latitude' => $placeData['latitude'] ?? null,
                    'longitude' => $placeData['longitude'] ?? null,
                ]);
            }

            $visitData = $request->input('visit');
            $visit = Visit::query()->create([
                'user_id' => $userId,
                'place_id' => $place->getAttribute('id'),
                'visit_date' => $visitData['visit_date'],
                'overall_rating' => 0,
                'notes' => $visitData['notes'] ?? null,
            ]);
            $visitId = $visit->getAttribute('id');

            foreach ($request->file('visit.photos', []) as $photo) {
                $path = $photo->store('visits', 'public');
                VisitPhoto::query()->create([
                    'visit_id' => $visitId,
                    'image_url' => $path,
                ]);
            }

            if (collect($request->post('participants'))->where('is_owner', true)->count() !== 1) {
                throw ValidationException::withMessages([
                    'participants' => 'The owner must be exactly one.'
                ]);
            }

            foreach ($request->post('participants') as $participantData) {
                $participant = $this->getParticipant($participantData, $visitId, $userId);

                foreach ($participantData['menus'] as $menuData) {
                    $menu = Menu::query()->firstOrCreate([
                        'place_id' => $place->getAttribute('id'),
                        'name' => $menuData['name'],
                    ], [
                        'description' => $menuData['description'] ?? null,
                        'photo' => $menuData['photo'] ?? null,
                    ]);

                    VisitMenu::query()->create([
                        'visit_id' => $visitId,
                        'menu_id' => $menu->getAttribute('id'),
                        'participant_id' => $participant->getAttribute('id'),
                        'price' => $menuData['price'],
                        'rating' => $menuData['rating'],
                        'notes' => $menuData['notes'] ?? null,
                    ]);
                }
            }
            $visitAverage = VisitMenu::query()->where('visit_id', '=', $visitId)->avg('rating');
            $visit->update(['overall_rating' => $visitAverage]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Visit created successfully',
            ]);
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw $e;
        }
    }

    /**
     * @throws Throwable
     * @throws ValidationException
     */
    public function update(UpdateVisitRequest $request, string $placeId, string $id): JsonResponse
    {
        $userId = auth()->id();

        $visit = Visit::query()->where('user_id', $userId)->where('place_id', $placeId)->where('id', $id)->firstOrFail();
        $visitId = $visit->getAttribute('id');

        try {
            DB::beginTransaction();

            $visit->update([
                'visit_date' => $request->input('visit.visit_date'),
                'notes' => $request->input('visit.notes'),
            ]);

            VisitMenu::query()->where('visit_id', '=', $visitId)->delete();
            VisitParticipant::query()->where('visit_id', '=', $visitId)->delete();
            VisitPhoto::query()->where('visit_id', '=', $visitId)->delete();

            foreach ($request->file('visit.photos', []) as $photo) {
                $path = $photo->store('visits', 'public');
                VisitPhoto::query()->create([
                    'visit_id' => $visitId,
                    'image_url' => $path,
                ]);
            }

            if (collect($request->post('participants'))->where('is_owner', true)->count() !== 1) {
                throw ValidationException::withMessages([
                    'participants' => 'The owner must be exactly one.'
                ]);
            }

            foreach ($request->post('participants') as $participantData) {
                $participant = $this->getParticipant($participantData, $visitId, $userId);

                foreach ($participantData['menus'] as $menuData) {
                    $menu = Menu::query()->firstOrCreate([
                        'place_id' => $placeId,
                        'name' => $menuData['name'],
                    ], [
                        'description' => $menuData['description'] ?? null,
                        'photo' => $menuData['photo'] ?? null,
                    ]);

                    VisitMenu::query()->create([
                        'visit_id' => $visitId,
                        'menu_id' => $menu->getAttribute('id'),
                        'participant_id' => $participant->getAttribute('id'),
                        'price' => $menuData['price'],
                        'rating' => $menuData['rating'],
                        'notes' => $menuData['notes'] ?? null,
                    ]);
                }
            }
            $visitAverage = VisitMenu::query()->where('visit_id', '=', $visitId)->avg('rating');
            $visit->update(['overall_rating' => $visitAverage]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Visit updated successfully',
            ]);

        }  catch (Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw $e;
        }
    }

    public function destroy(string $placeId, string $id): JsonResponse
    {
        Visit::query()->where('place_id', '=', $placeId)
            ->where('user_id', '=', auth()->id())
            ->where('id', '=', $id)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Visit deleted successfully',
        ]);
    }
}
