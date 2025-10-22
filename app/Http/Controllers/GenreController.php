<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GenreController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Genre::all());
    }

    public function show($id): JsonResponse
    {
        return response()->json(Genre::findOrFail($id));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $genre = Genre::create($validated);
        return response()->json($genre, 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $genre = Genre::findOrFail($id);
        $genre->update($request->all());
        return response()->json($genre);
    }

    public function destroy($id): JsonResponse
    {
        Genre::destroy($id);
        return response()->json(['message' => 'Genre deleted']);
    }
}
