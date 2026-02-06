<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use Spatie\Activitylog\Models\Activity;

class EquipmentController extends Controller
{
     public function store(StoreEquipmentRequest $request): JsonResponse
    {
        try {
            $equipment = Equipment::create($request->validated());

            // Log equipment creation
            activity()
                ->performedOn($equipment)
                ->withProperties([
                    'equipment_name' => $equipment->name,
                    'studio_id' => $equipment->studio_id,
                    'quantity' => $equipment->quantity,
                ])
                ->log('Equipment created');

            return response()->json([
                'success' => true,
                'message' => 'Equipment created successfully',
                'data' => $equipment
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage(),
            ], 500);
        }
    } 


    
    // Get all Equipment
    public function index(): JsonResponse
{
    try {
        $equipments = Equipment::all();

        if ($equipments->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No equipments found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $equipments
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error'   => $e->getMessage(),
        ], 500);
    }
}

 // Get single Equipment
public function show($id): JsonResponse
{
    try {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $equipment
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    // Update Equipment
   // Update Equipment
public function update(UpdateEquipmentRequest $request, $id): JsonResponse
{
    try {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment not found'
            ], 404);
        }

        $equipment->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Equipment updated successfully',
            'data' => $equipment
        ], 200);

    } catch (\Exception $e) {
 return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage(),
        ], 500);    }
}

    // Delete Equipment
public function destroy($id): JsonResponse
{
    try {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment not found'
            ], 404);
        }

        $equipment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Equipment deleted successfully'
        ], 200);

    } catch (\Exception $e) {
       return response()->json([
        'success' => false,
        'message' => 'Something went wrong',
        'error'   => $e->getMessage(),
    ], 500);    }
}

}