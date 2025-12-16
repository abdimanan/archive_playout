<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChannelContentRequest;
use App\Http\Requests\UpdateChannelContentRequest;
use App\Models\ChannelContent;
use Illuminate\Http\JsonResponse;

class ChannelContentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $channelContents = ChannelContent::query()
            ->with(['channel', 'content'])
            ->get();

        return response()->json([
            'data' => $channelContents,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreChannelContentRequest $request): JsonResponse
    {
        $channelContent = ChannelContent::query()->create($request->validated());

        return response()->json([
            'message' => 'Channel content created successfully',
            'data' => $channelContent->load(['channel', 'content']),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ChannelContent $channelContent): JsonResponse
    {
        return response()->json([
            'data' => $channelContent->load(['channel', 'content']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateChannelContentRequest $request, ChannelContent $channelContent): JsonResponse
    {
        $channelContent->update($request->validated());

        return response()->json([
            'message' => 'Channel content updated successfully',
            'data' => $channelContent->fresh()->load(['channel', 'content']),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ChannelContent $channelContent): JsonResponse
    {
        $channelContent->delete();

        return response()->json([
            'message' => 'Channel content deleted successfully',
        ]);
    }
}
