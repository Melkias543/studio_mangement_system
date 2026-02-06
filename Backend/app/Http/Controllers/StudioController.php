<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreStudioReqest;
use App\Http\Requests\UpdateStudioRequest;

class StudioController extends Controller
{
  
  public function search(Request $request)
{
    $request->validate([
        'name' => 'required|string',
    ]);

    $name = $request->input('name');

    // Search by name (case-insensitive, partial match)
    $studios = Studio::where('name', 'LIKE', "%{$name}%")->get();

    return response()->json($studios);
}
    
   public function store(StoreStudioReqest $request): JsonResponse
    {
        try {
            // Data already validated by StoreStudioRequest
            $data =$request->validated();
            // if($data->validation-fails()){

            // }
            $studio = Studio::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Studio created successfully',
                'data' => $studio
            ], 201);

        } catch (\Exception $e) {
            // Catch unexpected errors (e.g. DB issues)
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage(),
            ], 500);
        }
 }
    // Get all Studios
   public function index(): JsonResponse
{
    try {
        $studios = Studio::all();

        if ($studios->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No studios found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $studios
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
    }
}


    // Get single Studio
  public function show($id): JsonResponse
{
    try {
        $studio = Studio::find($id);

        if (!$studio) {
            return response()->json([
                'success' => false,
                'message' => 'Studio not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $studio
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
    }
}

// Update Studio
public function update(UpdateStudioRequest $request, $id): JsonResponse
{
    try {
        $studio = Studio::find($id);

        if (!$studio) {
            return response()->json([
                'success' => false,
                'message' => 'Studio not found'
            ], 404);
        }

        $studio->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Studio updated successfully',
            'data' => $studio
        ], 200);

    } catch (\Exception $e) {
     return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);}
}

// Delete Studio
public function destroy($id): JsonResponse
{
    try {
        $studio = Studio::find($id);

        if (!$studio) {
            return response()->json([
                'success' => false,
                'message' => 'Studio not found'
            ], 404);
        }

        $studio->delete();

        return response()->json([
            'success' => true,
            'message' => 'Studio deleted successfully'
        ], 200);

    } catch (\Exception $e) {
return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);    }
}

    // Common error handler
    private function errorResponse(\Exception $e): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage(),
        ], 500);
    }
}