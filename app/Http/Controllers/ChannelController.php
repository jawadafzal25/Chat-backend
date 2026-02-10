<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Channel;
use App\Http\Requests\StoreChannelRequest;
use Illuminate\Http\JsonResponse;

class ChannelController extends Controller
{

    public function index(): JsonResponse
    {
        $channels = Channel::all();
        if ($channels->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No channels created yet',
                'data' => []
            ], 200);
        }

        return response()->json([
            'success' => true,
            'data' => $channels
        ], 200);
    }


    public function store(StoreChannelRequest $request): JsonResponse
    {
        $channel = Channel::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Channel created successfully',
            'data' => $channel
        ], 201);
    }


    public function show(string $id): JsonResponse
    {
        $channel = Channel::find($id);

        if (!$channel) {
            return response()->json([
                'success' => false,
                'message' => 'Channel not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $channel
        ], 200);
    }


    public function update(StoreChannelRequest $request, string $id): JsonResponse
    {
        $channel = Channel::find($id);

        if (!$channel) {
            return response()->json([
                'success' => false,
                'message' => 'Channel not found'
            ], 404);
        }

        $channel->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Channel updated successfully',
            'data' => $channel
        ], 200);
    }
    public function destroy(string $id): JsonResponse
    {
        $channel = Channel::find($id);
        if (!$channel) {
            return response()->json([
                'success' => false,
                'message' => 'Channel not found'
            ], 404);
        }
        $channel->delete();
        return response()->json([
            'success' => true,
            'message' => 'Channel deleted successfully'
        ], 200);
    }
}
