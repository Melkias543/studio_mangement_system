<?php

namespace App\Http\Controllers;

use App\Models\StaffProfile;
use App\Models\User;
use App\Http\Requests\StoreStaffProfileRequest;
use App\Http\Requests\UpdateStaffProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Exception;
use Spatie\Activitylog\Models\Activity;

class StaffProfileController extends Controller
{
    /**
     * Display a listing of staff profiles.
     */
    public function index()
    {
        try {
            $profiles = StaffProfile::with(['user:id,full_name,email', 'studio:id,name,location'])
                ->get()
                ->map(function ($profile) {
                    return [
                        'id'          => $profile->id,
                        'staff_role'  => $profile->staff_role,
                        'hourly_rate' => $profile->hourly_rate,
                        'is_active'   => $profile->is_active,
                        'user' => [
                            'id'        => $profile->user->id,
                            'full_name' => $profile->user->full_name,
                            'email'     => $profile->user->email,
                        ],
                        'studio' => [
                            'id'       => $profile->studio->id,
                            'name'     => $profile->studio->name,
                            'location' => $profile->studio->location,
                        ],
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Staff profiles retrieved successfully',
                'data'    => $profiles
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch staff profiles',
                'error'   => $e->getMessage()
            ], 500);
        }
    }



    /**
     * Store a newly created staff profile.
     */
    public function store(StoreStaffProfileRequest $request)
    {
        try {
            $data = $request->validated();

            $user = User::findOrFail($data['user_id']);

            // Prevent duplicate profile
            if (StaffProfile::where('user_id', $user->id)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Staff profile for this user already exists.'
                ], 422);
            }

            $data['id'] = Str::uuid()->toString();
            $data['is_active'] = $data['is_active'] ?? true;
            $data['hourly_rate'] = $data['hourly_rate'] ?? 0.00;

            DB::transaction(function () use (&$profile, $data, $user) {
                if (! $user->hasRole('staff')) {
                    $user->assignRole('staff');
                }
                $profile = StaffProfile::create($data);
            });

            // Log staff profile creation
            activity()
                ->performedOn($profile)
                ->withProperties([
                    'staff_role' => $profile->staff_role,
                    'user_name' => $user->full_name,
                    'studio_id' => $profile->studio_id,
                    'hourly_rate' => $profile->hourly_rate,
                ])
                ->log('Staff profile created');

            return response()->json([
                'success' => true,
                'message' => 'Staff profile created successfully',
                'data' => $profile->load(['user', 'studio'])
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create staff profile',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display a specific staff profile.
     */
    public function show(string $id)
    {
        try {
            $profile = StaffProfile::with(['user:id,full_name,email', 'studio:id,name,location'])->find($id);

            if (!$profile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Staff profile not found'
                ], 404);
            }

            // Transform profile to match index structure
            $profileData = [
                'id'          => $profile->id,
                'staff_role'  => $profile->staff_role,
                'hourly_rate' => $profile->hourly_rate,
                'is_active'   => (bool)$profile->is_active,
                'user' => [
                    'id'        => $profile->user->id,
                    'full_name' => $profile->user->full_name,
                    'email'     => $profile->user->email,
                ],
                'studio' => [
                    'id'       => $profile->studio->id,
                    'name'     => $profile->studio->name,
                    'location' => $profile->studio->location,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Staff profile retrieved successfully',
                'data'    => $profileData
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch staff profile',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update a staff profile.
     */
    public function update(UpdateStaffProfileRequest $request, string $id)
    {
        try {
            $profile = StaffProfile::with(['user:id,full_name,email', 'studio:id,name,location'])->find($id);

            if (!$profile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Staff profile not found'
                ], 404);
            }

            $profile->update($request->validated());

            // Transform updated profile
            $profileData = [
                'id'          => $profile->id,
                'staff_role'  => $profile->staff_role,
                'hourly_rate' => $profile->hourly_rate,
                'is_active'   => (bool)$profile->is_active,
                'user' => [
                    'id'        => $profile->user->id,
                    'full_name' => $profile->user->full_name,
                    'email'     => $profile->user->email,
                ],
                'studio' => [
                    'id'       => $profile->studio->id,
                    'name'     => $profile->studio->name,
                    'location' => $profile->studio->location,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Staff profile updated successfully',
                'data'    => $profileData
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update staff profile',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Delete a staff profile.
     */
    public function destroy(string $id)
    {
        try {
            $profile = StaffProfile::find($id);

            if (!$profile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Staff profile not found'
                ], 404);
            }

            $profile->delete();

            return response()->json([
                'success' => true,
                'message' => 'Staff profile deleted successfully'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete staff profile',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
