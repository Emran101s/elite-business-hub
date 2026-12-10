<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Each account stores only its own workspace layout. The browser validates it on load.
 * Nesting is capped because a MySQL JSON column refuses documents deeper than 100 levels.
 */
class LayoutController extends Controller
{
    private const int MAX_DEPTH = 32;

    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate(['layout' => ['required', 'string', 'json', 'max:20000']]);

        $layout = json_decode($data['layout'], true, self::MAX_DEPTH);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw ValidationException::withMessages(['layout' => 'The layout is nested too deeply.']);
        }

        $user = $request->user();
        $user->layout = $layout;
        $user->saveQuietly();

        return response()->json(['ok' => true]);
    }
}
