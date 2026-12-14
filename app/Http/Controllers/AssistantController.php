<?php

namespace App\Http\Controllers;

use App\Services\DawraAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function __invoke(Request $request, DawraAssistant $assistant): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:300'],
        ]);

        return response()->json([
            'reply' => $assistant->reply($request->user(), $validated['message']),
        ]);
    }
}
