<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\BookingEquipment;
use App\Models\Booking;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingEquipmentController extends Controller
{
    // Get equipment for a specific booking
    public function byBooking($bookingId): JsonResponse
    {
        try {
            $booking = Booking::find($bookingId);

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found'
                ], 404);
            }

            // Check authorization
            /** @var User|null $user */
            $user = auth('sanctum')->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            if (!$user->hasRole('super_admin') && 
                !$user->hasRole('admin') && 
                $booking->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $equipment = BookingEquipment::with('equipment')
                ->where('booking_id', $bookingId)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $equipment
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Add equipment to booking
    public function store(Request $request, $bookingId): JsonResponse
    {
        try {
            $request->validate([
                'equipment_id' => 'required|exists:equipments,id',
                'quantity' => 'required|integer|min:1'
            ]);

            $booking = Booking::find($bookingId);

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found'
                ], 404);
            }

            // Check authorization
            /** @var User|null $user */
            $user = auth('sanctum')->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            if (!$user->hasRole('super_admin') && 
                !$user->hasRole('admin') && 
                $booking->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            // Check if equipment is already added to booking
            $existing = BookingEquipment::where('booking_id', $bookingId)
                ->where('equipment_id', $request->equipment_id)
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Equipment already added to this booking'
                ], 400);
            }

            $bookingEquipment = BookingEquipment::create([
                'booking_id' => $bookingId,
                'equipment_id' => $request->equipment_id,
                'quantity' => $request->quantity
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Equipment added to booking successfully',
                'data' => $bookingEquipment->load('equipment')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Remove equipment from booking
    public function destroy($bookingId, $equipmentId): JsonResponse
    {
        try {
            $booking = Booking::find($bookingId);

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found'
                ], 404);
            }

            // Check authorization
            /** @var User|null $user */
            $user = auth('sanctum')->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            if (!$user->hasRole('super_admin') && 
                !$user->hasRole('admin') && 
                $booking->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

        $detached = $booking->equipment()->detach($equipmentId);

        if ($detached === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment not found in this booking'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Equipment removed from booking successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
  }
 }
}
