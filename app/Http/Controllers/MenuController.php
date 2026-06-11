<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function uploadPhotoMenu(Request $request): JsonResponse
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $photo = $request->file('photo')?->store(config('filesystems.directories.menus'), 'local');

        return response()->json([
            'success' => true,
            'photo' => $photo,
        ]);
    }
}
