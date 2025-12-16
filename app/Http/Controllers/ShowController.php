<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShowRequest;
use App\Http\Requests\UpdateShowRequest;
use App\Models\Show;
use Illuminate\Http\JsonResponse;

class ShowController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $shows = Show::query()
            ->with('episodes')
            ->get();

        return response()->json([
            'data' => $shows,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreShowRequest $request): JsonResponse
    {
        $show = Show::query()->create($request->validated());

        return response()->json([
            'message' => 'Show created successfully',
            'data' => $show,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $show = Show::query()
            ->with('episodes')
            ->findOrFail($id);

        return response()->json([
            'data' => $show,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateShowRequest $request, string $id): JsonResponse
    {
        $show = Show::query()->findOrFail($id);
        $show->update($request->validated());

        return response()->json([
            'message' => 'Show updated successfully',
            'data' => $show->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $show = Show::query()->findOrFail($id);
        $show->delete();

        return response()->json([
            'message' => 'Show deleted successfully',
        ]);
    }
}
