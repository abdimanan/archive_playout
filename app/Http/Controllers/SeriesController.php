<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSeriesRequest;
use App\Http\Requests\UpdateSeriesRequest;
use App\Models\Series;
use Illuminate\Http\JsonResponse;

class SeriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $series = Series::query()
            ->with('show')
            ->get();

        return response()->json([
            'data' => $series,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSeriesRequest $request): JsonResponse
    {
        $series = Series::query()->create($request->validated());

        return response()->json([
            'message' => 'Series episode created successfully',
            'data' => $series->load('show'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Series $series): JsonResponse
    {
        return response()->json([
            'data' => $series->load('show'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSeriesRequest $request, Series $series): JsonResponse
    {
        $series->update($request->validated());

        return response()->json([
            'message' => 'Series episode updated successfully',
            'data' => $series->fresh()->load('show'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Series $series): JsonResponse
    {
        $series->delete();

        return response()->json([
            'message' => 'Series episode deleted successfully',
        ]);
    }
}
