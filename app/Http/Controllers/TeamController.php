<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Http\Requests\StoreTeamRequest;
use Illuminate\Http\JsonResponse;

class TeamController extends Controller
{

    public function index(): JsonResponse
    {
       $teams = Team::all();

    if ($teams->isEmpty()) {
        return response()->json([
            'success' => true,
            'message' => 'No teams created yet',
            'data' => []
        ], 200);
    }

    return response()->json([
        'success' => true,
        'data' => $teams
    ], 200);
}
    public function store(StoreTeamRequest $request): JsonResponse
    {
        $team = Team::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Team created successfully',
            'data' => $team
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $team = Team::find($id);

        if (!$team) {
            return response()->json([
                'success' => false,
                'message' => 'Team not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $team
        ], 200);
    }

    public function update(StoreTeamRequest $request, string $id): JsonResponse
    {
        $team = Team::find($id);

        if (!$team) {
            return response()->json([
                'success' => false,
                'message' => 'Team not found'
            ], 404);
        }

        $team->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Team updated successfully',
            'data' => $team
        ], 200);
    }


    public function destroy(string $id): JsonResponse
    {
        $team = Team::find($id);

        if (!$team) {
            return response()->json([
                'success' => false,
                'message' => 'Team not found'
            ], 404);
        }

        $team->delete();

        return response()->json([
            'success' => true,
            'message' => 'Team deleted successfully'
        ], 200);
    }

}
