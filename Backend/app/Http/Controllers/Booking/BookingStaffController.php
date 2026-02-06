<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\BookingStaff;
use App\Models\Booking;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingStaffController extends Controller
{
    // Get staff for a specific booking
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

            $staff = BookingStaff::with('staff')
                ->where('booking_id', $bookingId)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $staff
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Add staff to booking
    public function store(Request $request, $bookingId): JsonResponse
    {
        try {
            $request->validate([
                'staff_id' => 'required|exists:staff_profiles,id'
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

            // Check if staff is already assigned to booking
            $existing = BookingStaff::where('booking_id', $bookingId)
                ->where('staff_id', $request->staff_id)
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Staff already assigned to this booking'
                ], 400);
            }

            $bookingStaff = BookingStaff::create([
                'booking_id' => $bookingId,
                'staff_id' => $request->staff_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Staff assigned to booking successfully',
                'data' => $bookingStaff->load('staff')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Remove staff from booking
    public function destroy($bookingId, $staffId): JsonResponse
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

            $bookingStaff = BookingStaff::where('booking_id', $bookingId)
                ->where('staff_id', $staffId)
                ->first();

            if (!$bookingStaff) {
                return response()->json([
                    'success' => false,
                    'message' => 'Staff not found in this booking'
                ], 404);
            }

            $bookingStaff->delete();

            return response()->json([
                'success' => true,
                'message' => 'Staff removed from booking successfully'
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
