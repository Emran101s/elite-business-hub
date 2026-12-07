<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Each account stores only its own workspace layout. The browser validates it on load. */
class LayoutController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate(['layout' => ['required', 'string', 'json', 'max:20000']]);

        $user = $request->user();
        $user->layout = json_decode($data['layout'], true);
        $user->saveQuietly();

        return response()->json(['ok' => true]);
    }
}
