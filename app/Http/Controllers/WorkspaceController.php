<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Workspace;
use App\Http\Requests\StoreWorkspaceRequest;
use Illuminate\Http\JsonResponse;

class WorkspaceController extends Controller
{
    // Display workspaces
    public function index(): JsonResponse
    {
        $workspaces = Workspace::all();
        if ($workspaces->isEmpty()) {
             return response()->json([
               'success' => true,
               'message' => 'No workspaces created yet',
             'data' => []
           ], 200);
    }

    return response()->json([
        'success' => true,
        'data' => $workspaces
    ], 200);
}

      # Store a workspace
    public function store(StoreWorkspaceRequest $request): JsonResponse
    {
        $workspace = Workspace::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Workspace created successfully',
            'data' => $workspace
        ], 201);
    }


      # Display a single workspace

    public function show(string $id): JsonResponse
    {
        $workspace = Workspace::find($id);

        if (!$workspace) {
            return response()->json([
                'success' => false,
                'message' => 'Workspace not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $workspace
        ], 200);
    }
      // Update a workspace
    public function update(StoreWorkspaceRequest $request, string $id): JsonResponse
    {
        $workspace = Workspace::find($id);

        if (!$workspace) {
            return response()->json([
                'success' => false,
                'message' => 'Workspace not found'
            ], 404);
        }

        $workspace->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Workspace updated successfully',
            'data' => $workspace
        ], 200);
    }
     # 3 Delete a workspace
    public function destroy(string $id): JsonResponse
    {
        $workspace = Workspace::find($id);

        if (!$workspace) {
            return response()->json([
                'success' => false,
                'message' => 'Workspace not found'
            ], 404);
        }

        $workspace->delete();

        return response()->json([
            'success' => true,
            'message' => 'Workspace deleted successfully'
        ], 200);
    }
}

