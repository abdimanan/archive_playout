<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChannelRequest;
use App\Http\Requests\UpdateChannelRequest;
use App\Models\Channel;
use Illuminate\Http\JsonResponse;

class ChannelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $channels = Channel::query()
            ->with('contents')
            ->get();

        return response()->json([
            'data' => $channels,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreChannelRequest $request): JsonResponse
    {
        $channel = Channel::query()->create($request->validated());

        return response()->json([
            'message' => 'Channel created successfully',
            'data' => $channel,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $channel = Channel::query()
            ->with('contents')
            ->findOrFail($id);

        return response()->json([
            'data' => $channel,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateChannelRequest $request, string $id): JsonResponse
    {
        $channel = Channel::query()->findOrFail($id);
        $channel->update($request->validated());

        return response()->json([
            'message' => 'Channel updated successfully',
            'data' => $channel->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $channel = Channel::query()->findOrFail($id);
        $channel->delete();

        return response()->json([
            'message' => 'Channel deleted successfully',
        ]);
    }
}
