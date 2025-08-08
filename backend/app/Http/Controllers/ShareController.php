<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShareController extends Controller
{
    /**
     * Share a document
     */
    public function share(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'type' => 'required|in:resume,cover_letter',
        ]);

        $user = $request->user();

        // Check if user has Pro subscription
        if (!$user->isPro()) {
            return response()->json([
                'error' => 'Sharing is available for Pro users only.',
            ], 403);
        }

        try {
            // Create a share token
            $shareToken = Str::random(32);

            // Save the shared content
            $generation = Generation::create([
                'user_id' => $user->id,
                'type' => $request->type,
                'content' => $request->content,
                'form_data' => [],
                'share_token' => $shareToken,
            ]);

            $shareUrl = url('/shared/' . $shareToken);

            return response()->json([
                'shareUrl' => $shareUrl,
                'message' => 'Document shared successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to share document. Please try again.',
            ], 500);
        }
    }

    /**
     * Get shared document
     */
    public function getShared($token)
    {
        $generation = Generation::where('share_token', $token)->first();

        if (!$generation) {
            return response()->json([
                'error' => 'Shared document not found.',
            ], 404);
        }

        return response()->json([
            'content' => $generation->content,
            'type' => $generation->type,
            'created_at' => $generation->created_at,
        ]);
    }
} 