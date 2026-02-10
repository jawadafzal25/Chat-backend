<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use MongoDB\Client;
class FileController extends Controller

{
    public function upload(Request $request): JsonResponse
{
    $request->validate([
        'file' => 'required|file|max:10240' 
    ]);

    $file = $request->file('file');


    $client = new Client(env('DB_URI', 'mongodb://127.0.0.1:27017'));
    $database = $client->selectDatabase(env('DB_DATABASE', 'chat'));
    $bucket = $database->selectGridFSBucket();

          # Upload file to GridFS
    $fileId = $bucket->uploadFromStream(
        $file->getClientOriginalName(),
        fopen($file->getRealPath(), 'r'),
        [
            'metadata' => [
                'mime_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
            ]
        ]
    );

    return response()->json([
        'success' => true,
        'message' => 'File uploaded successfully',
        'file' => [
            'file_id' => (string) $fileId,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]
    ], 201);
}
}

