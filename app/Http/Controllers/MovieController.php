<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use App\Models\Movie;
use Illuminate\Http\JsonResponse;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $movies = Movie::query()
            ->with('channelContents.channel')
            ->get();

        return response()->json([
            'data' => $movies,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMovieRequest $request): JsonResponse
    {
        $movie = Movie::query()->create($request->validated());

        return response()->json([
            'message' => 'Movie created successfully',
            'data' => $movie,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $movie = Movie::query()
            ->with('channelContents.channel')
            ->findOrFail($id);

        return response()->json([
            'data' => $movie,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMovieRequest $request, string $id): JsonResponse
    {
        $movie = Movie::query()->findOrFail($id);
        $movie->update($request->validated());

        return response()->json([
            'message' => 'Movie updated successfully',
            'data' => $movie->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $movie = Movie::query()->findOrFail($id);
        $movie->delete();

        return response()->json([
            'message' => 'Movie deleted successfully',
        ]);
    }
}
