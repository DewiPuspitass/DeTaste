<?php

namespace App\Http\Helpers;

use App\Models\Companion;
use App\Models\VisitParticipant;
use Illuminate\Database\Eloquent\Model;

trait StoreVisitHelper
{
    /**
     * @param mixed $participantData
     * @param mixed $visitId
     * @param int|string|null $userId
     * @return VisitParticipant|Model
     */
    public function getParticipant(mixed $participantData, mixed $visitId, int|string|null $userId): Model|VisitParticipant
    {
        if ($participantData['is_owner'] ?? false) {
            $participant = VisitParticipant::query()->create([
                'visit_id' => $visitId,
                'user_id' => $userId,
                'companion_id' => null,
            ]);
        } else {
            $companion = Companion::query()->firstOrCreate([
                'user_id' => $userId,
                'name' => $participantData['name'],
            ]);

            $participant = VisitParticipant::query()->create([
                'visit_id' => $visitId,
                'user_id' => null,
                'companion_id' => $companion->getAttribute('id'),
            ]);
        }
        return $participant;
    }
}
