<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Exception;
use App\Models\Studio; 

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(Request $request)
    {
        try {
            $query = User::query();

            // Optional search
            if ($request->has('search')) {
                $search = $request->input('search');
                $query->where('full_name', 'like', "%{$search}%");
            }

            $users = $query->paginate(8);

            // Transform only necessary fields
            $users->getCollection()->transform(function ($user) {
                return [
                    'id' => $user->id,
                    'full_name' => $user->full_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'profile_picture' => $user->profile_picture,
                    'role' => $user->role,
                    'is_blocked' => (bool) $user->is_blocked,
                    'blocked_at' => $user->is_blocked ? $user->updated_at->toISOString() : null,
                    'studio_id' => $user->studio_id,
                    'studio_name' => $user->studio ? $user->studio->name : null
                ];
            });

            return response()->json([
                "success" => true,
                "data" => [
                    "users" => $users->items(),
                    "current_page" => $users->currentPage(),
                    "per_page" => $users->perPage(),
                    "count" => $users->count(),
                    "total" => $users->total()
                ],
                "message" => "Users retrieved successfully"
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Failed to fetch users",
                "error" => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request)
    {
        try {
            $data = $request->validated();

            // Generate unique ID
            $data['id'] = Str::uuid()->toString();
            // Hash password
            $data['password'] = Hash::make($data['password']);

            $user = User::create($data);
            
            if (empty($data['role'])) {
                $user->assignRole($data['role']);
            }

            // Assign role

            // Return only necessary user fields
            $userData = [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'email' => $user->email,
                'phone' => $user->phone,
                'profile_picture' => $user->profile_picture,
                'role' => $user->getRoleNames()->first(),
                'is_blocked' => (bool) $user->is_blocked
            ];

            return response()->json([
                "success" => true,
                "message" => "User created successfully",
                "data" => $userData
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Failed to create user",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display single user.
     */
    public function show(string $id)
    {
        try {
            $user = User::find($id);
             if (!$user) {
                return response()->json([
                    "success" => false,
                    "message" => "User not found"
                ], 404);
            }
            // Return only necessary user fields
            $userData = [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'email' => $user->email,
                'phone' => $user->phone,
                'profile_picture' => $user->profile_picture,
                'role' => $user->getRoleNames()->first(),
                'is_blocked' => (bool) $user->is_blocked,
                'blocked_at' => $user->is_blocked ? $user->updated_at->toISOString() : null
            ];

          

            return response()->json([
                "success" => true,
                "message" => "User retrieved successfully",
                "data" => $userData
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Failed to fetch user",
                "error" => $e->getMessage()
            ], 500);
            }
        }
        
    /**
     * Update user.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    "success" => false,
                    "message" => "User not found"
                ], 404);
            }

            $data = $request->validated();

            // Re-hash password if updated
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $user->update($data);

            // Update role if provided
            if (!empty($data['role'])) {
                $user->syncRoles($data['role']);
            }

            // Prepare response data
            $userData = [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'email' => $user->email,
                'phone' => $user->phone,
                'profile_picture' => $user->profile_picture,
                'role' => $user->getRoleNames()->first(),
                'is_blocked' => (bool) $user->is_blocked,
                'blocked_at' => $user->is_blocked ? $user->updated_at->toISOString() : null
            ];

            return response()->json([
                "success" => true,
                "data" => $userData,
                "message" => "User updated successfully"
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Failed to update user",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Assign a studio to a studio-level admin.
     */
    public function assignStudio(Request $request, string $id)
    {
        try {
            $request->validate([
                'studio_id' => 'required|uuid|exists:studios,id',
            ]);

            // Find the user
            $user = User::find($id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Check if user has admin role
            if (!$user->hasRole('admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'User must have admin role to be assigned to a studio'
                ], 422);
            }

            // Check if user is blocked
            if ($user->is_blocked) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot assign studio to a blocked user'
                ], 422);
            }

            $studioId = $request->input('studio_id');
            $studio = Studio::find($studioId);

            if (!$studio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Studio not found'
                ], 404);
            }

            // Check if this studio already has an admin assigned
            $existingAdmin = User::where('studio_id', $studioId)
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'admin');
                })
                ->first();

            if ($existingAdmin && $existingAdmin->id !== $id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Studio already has an admin assigned',
                    'data' => [
                        'existing_admin' => [
                            'id' => $existingAdmin->id,
                            'full_name' => $existingAdmin->full_name,
                            'email' => $existingAdmin->email
                        ],
                        'studio' => [
                            'id' => $studio->id,
                            'name' => $studio->name
                        ]
                    ]
                ], 422);
            }

            // Check if this admin is already assigned to another studio
            if ($user->studio_id && $user->studio_id !== $studioId) {
                $currentStudio = Studio::find($user->studio_id);
                return response()->json([
                    'success' => false,
                    'message' => 'Admin is already assigned to another studio',
                    'data' => [
                        'current_studio' => [
                            'id' => $currentStudio->id,
                            'name' => $currentStudio->name
                        ],
                        'requested_studio' => [
                            'id' => $studio->id,
                            'name' => $studio->name
                        ]
                    ]
                ], 422);
            }

            // Assign the studio to the admin
            $user->studio_id = $studioId;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Studio assigned to admin successfully',
                'data' => [
                    'id' => $user->id,
                    'full_name' => $user->full_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'profile_picture' => $user->profile_picture,
                    'role' => $user->getRoleNames()->first(),
                    'studio_id' => $user->studio_id,
                    'studio_name' => $studio->name,
                    'is_blocked' => (bool) $user->is_blocked,
                    'blocked_at' => $user->is_blocked ? $user->updated_at->toISOString() : null
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to assign studio',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Delete user.
     */
    public function destroy(string $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    "success" => false,
                    "message" => "User not found"
                ], 404);
            }

            $user->delete();

            return response()->json([
                "success" => true,
                "message" => "User deleted successfully"
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                "success" => false,
                "message" => "Failed to delete user",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Block a user from the system.
     */
    public function blockUser(string $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Prevent blocking super_admin users
            if ($user->hasRole('super_admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot block super admin users'
                ], 422);
            }

            // Prevent blocking yourself
            if ($user->id === auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot block yourself'
                ], 422);
            }

            $user->is_blocked = true;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'User blocked successfully',
                'data' => [
                    'id' => $user->id,
                    'full_name' => $user->full_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'profile_picture' => $user->profile_picture,
                    'role' => $user->getRoleNames()->first(),
                    'is_blocked' => true,
                    'blocked_at' => now()->toISOString()
                ]
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to block user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Unblock a user from the system.
     */
    public function unblockUser(string $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Check if user is already unblocked
            if (!$user->is_blocked) {
                return response()->json([
                    'success' => false,
                    'message' => 'User is not blocked'
                ], 422);
            }

            $user->is_blocked = false;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'User unblocked successfully',
                'data' => [
                    'id' => $user->id,
                    'full_name' => $user->full_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'profile_picture' => $user->profile_picture,
                    'role' => $user->getRoleNames()->first(),
                    'is_blocked' => false,
                    'unblocked_at' => now()->toISOString()
                ]
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to unblock user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Unassign a studio from an admin user.
     */
    public function unassignStudio(string $id)
    {
        try {
            $user = User::find($id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Check if user has admin role
            if (!$user->hasRole('admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'User must have admin role to unassign from studio'
                ], 422);
            }

            // Check if user is currently assigned to a studio
            if (!$user->studio_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'User is not currently assigned to any studio'
                ], 422);
            }

            $studio = Studio::find($user->studio_id);
            $studioName = $studio ? $studio->name : 'Unknown Studio';

            // Unassign the studio
            $user->studio_id = null;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Studio unassigned from admin successfully',
                'data' => [
                    'id' => $user->id,
                    'full_name' => $user->full_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'profile_picture' => $user->profile_picture,
                    'role' => $user->getRoleNames()->first(),
                    'studio_id' => null,
                    'unassigned_from_studio' => [
                        'id' => $studio ? $studio->id : null,
                        'name' => $studioName
                    ],
                    'is_blocked' => (bool) $user->is_blocked,
                    'blocked_at' => $user->is_blocked ? $user->updated_at->toISOString() : null
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to unassign studio',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
