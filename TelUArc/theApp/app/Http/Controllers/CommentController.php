<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function index(int $artworkId): JsonResponse
    {
        $comments = Comment::with('user')
            ->where('artwork_id', $artworkId)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json($comments);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'artwork_id' => 'required|exists:artworks,id',
            'content' => 'required|string',
        ]);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'artwork_id' => $validated['artwork_id'],
            'content' => $validated['content'],
        ]);

        return response()->json($comment->load('user'), 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $comment = Comment::findOrFail($id);
        
        if ($comment->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $comment->delete();
        
        return response()->json(['message' => 'Comment deleted successfully']);
    }
}