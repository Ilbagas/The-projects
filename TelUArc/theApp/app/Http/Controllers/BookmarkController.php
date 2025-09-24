<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Bookmark;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function index(): JsonResponse
    {
        $bookmarks = Bookmark::with('artwork.user', 'artwork.tags')
            ->where('user_id', Auth::id())
            ->get()
            ->pluck('artwork');
            
        return response()->json($bookmarks);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'artwork_id' => 'required|exists:artworks,id',
        ]);

        $bookmark = Bookmark::firstOrCreate([
            'user_id' => Auth::id(),
            'artwork_id' => $validated['artwork_id'],
        ]);

        return response()->json($bookmark, 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $bookmark = Bookmark::where('user_id', Auth::id())
            ->where('artwork_id', $id)
            ->firstOrFail();
            
        $bookmark->delete();
        
        return response()->json(['message' => 'Bookmark removed successfully']);
    }

    public function clearAll(): JsonResponse
    {
        Bookmark::where('user_id', Auth::id())->delete();
        
        return response()->json(['message' => 'All bookmarks cleared']);
    }
}