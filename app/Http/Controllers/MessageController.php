<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreMessageRequest;

class MessageController extends Controller
{
    /**
     * Get all messages
     */
    public function index(): JsonResponse
    {
        $messages = Message::all();

        if ($messages->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No messages found',
                'data' => []
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }

    /**
     * Store a new message
     */

    public function store(StoreMessageRequest $request): JsonResponse
    {
        $data = $request->validated();

        $message = Message::create([
            'sender_id'   => $data['sender_id'],
            'receiver_id' => $data['receiver_id'] ?? null,
            'channel_id'  => $data['channel_id'] ?? null,
            'type'        => $data['type'],
            'content'     => $data['content'],

            //  attachment metadata optional
            'attachments'  => $data['attachment'] ?? null,

            'status'      => 'sent',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'data'    => $message
        ], 201);
    }

    /**
     * Get all messages for a channel
     */
    public function channelMessages(string $channelId): JsonResponse
    {
        $messages = Message::where('channel_id', $channelId)
            ->where('type', 'public')
            ->get();

        if ($messages->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No messages in this channel',
                'data' => []
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }


    public function privateMessages(string $userId): JsonResponse
    {
        $messages = Message::where('receiver_id', $userId)
            ->where('type', 'private')
            ->get();

        if ($messages->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No private messages for this user',
                'data' => []
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }


    public function destroy(string $id): JsonResponse
    {
        $message = Message::find($id);

        if (!$message) {
            return response()->json([
                'success' => false,
                'message' => 'Message not found'
            ], 404);
        }

        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Message deleted successfully'
        ]);
    }
}
