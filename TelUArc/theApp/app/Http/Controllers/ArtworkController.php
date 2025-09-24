<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ArtworkController extends Controller
{
    public function index(): JsonResponse
    {
        $artworks = Artwork::with('user', 'tags')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json($artworks);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'main_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        $mainImagePath = $request->file('main_image')->store('artworks', 'public');
        
        $additionalImages = [];
        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $image) {
                $additionalImages[] = $image->store('artworks', 'public');
            }
        }

        $artwork = Artwork::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'main_image' => $mainImagePath,
            'additional_images' => $additionalImages,
        ]);

        if (isset($validated['tags'])) {
            $tags = [];
            foreach ($validated['tags'] as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tags[] = $tag->id;
            }
            $artwork->tags()->attach($tags);
        }

        return response()->json($artwork->load('user', 'tags'), 201);
    }

    public function show(int $id): JsonResponse
    {
        $artwork = Artwork::with('user', 'tags', 'comments.user')
            ->findOrFail($id);
            
        $artwork->increment('views');
        
        return response()->json($artwork);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $artwork = Artwork::findOrFail($id);
        
        if ($artwork->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        $artwork->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ]);

        if (isset($validated['tags'])) {
            $tags = [];
            foreach ($validated['tags'] as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tags[] = $tag->id;
            }
            $artwork->tags()->sync($tags);
        }

        return response()->json($artwork->load('user', 'tags'));
    }

    public function destroy(int $id): JsonResponse
    {
        $artwork = Artwork::findOrFail($id);
        
        if ($artwork->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        Storage::disk('public')->delete($artwork->main_image);
        if ($artwork->additional_images) {
            foreach ($artwork->additional_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $artwork->delete();
        
        return response()->json(['message' => 'Artwork deleted successfully']);
    }
}