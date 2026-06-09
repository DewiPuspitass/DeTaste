<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index(): JsonResponse
    {
        if (is_null($user = User::query()->where('id', '=', auth()->id())->first())){
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = User::query()->where('id', '=', auth()->id())->firstOrFail();
        $disk = config('filesystems.default');
        $dataToUpdate = [
            'name'  => $request->post('name'),
            'email' => $request->post('email'),
            'phone' => $request->post('phone'),
        ];

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk($disk)->exists($user->photo)) {
                Storage::disk($disk)->delete($user->photo);
            }

            $dataToUpdate['photo'] = $request->file('photo')->store('profiles', $disk);
        }

        $user->update($dataToUpdate);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully'
        ]);
    }

    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        $user = User::query()->where('id', '=', auth()->id())->firstOrFail();

        if (! Hash::check($request->post('old_password'), $user->getAttribute('password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Your old password does not match'
            ], 400);
        }

        $user->update([
            'password' => Hash::make($request->post('password'))
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully'
        ]);
    }
}
