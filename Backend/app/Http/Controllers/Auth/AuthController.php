<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserOtp;
use App\Mail\OtpMail;
use App\Services\TemporaryUserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Exception;
use Spatie\Activitylog\Models\Activity;
use Carbon\Carbon;

class AuthController extends Controller
{
    protected $temporaryUserService;

    public function __construct(TemporaryUserService $temporaryUserService)
    {
        $this->temporaryUserService = $temporaryUserService;
    }

    /**
     * POST /register
     */
    public function register(Request $request)
    {
        try {
            $data = $request->validate([
                'full_name' => 'required|string|max:150',
                'email' => 'required|email|max:150|unique:users,email',
                'password' => 'required|string|min:8|confirmed',
                'phone' => 'nullable|string|max:20|unique:users,phone',
                'profile_picture' => 'nullable|string',
            ]);

            // Store user data temporarily (password will be hashed in the service)
            $tempUserId = $this->temporaryUserService->storeTemporaryUser($data);

            // Generate OTP and store it
            $otp = (string) random_int(100000, 999999);
            $this->temporaryUserService->storeOtpForTempUser($tempUserId, $otp);

            // Send OTP email
            Mail::to($data['email'])->send(new OtpMail($otp));

            return response()->json([
                'success' => true,
                'message' => 'Registration initiated. Please verify the OTP sent to your email.',
                'data' => [
                    'temp_user_id' => $tempUserId,
                    'email' => $data['email'],
                ]
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /login
     */
    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required|email|max:150',
                'password' => 'required|string',
            ]);

            $user = User::where('email', $credentials['email'])->first();

            if (!$user || !Hash::check($credentials['password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            if (is_null($user->email_verified_at)) {
                return response()->json([
                    'success' => false,
                    'requires_otp' => true,
                    'message' => 'Please verify your email with the OTP sent to you.'
                ], 403);
            }

            // Log in the user in session for Filament
            Auth::login($user);

            // Log user login
            activity()
                ->causedBy($user)
                ->performedOn($user)
                ->withProperties([
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ])
                ->log('User logged in');

            $token = $user->createToken('api')->plainTextToken;

            $userData = $user->only([
                'id', 'full_name', 'email', 'phone'
            ]);
            $userData['role'] = $user->roles->first()->name ?? 'customer';

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => $userData,
                    'token' => $token
                ]
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /verify-otp
     */
    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'temp_user_id' => 'required|string',
            'code' => 'required|string|size:6',
        ]);

        // Check if temporary user data exists
        if (!$this->temporaryUserService->hasTemporaryUser($data['temp_user_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Registration session expired. Please register again.'
            ], 422);
        }

        // Verify OTP
        if (!$this->temporaryUserService->verifyOtpForTempUser($data['temp_user_id'], $data['code'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired code.'
            ], 422);
        }

        // Get temporary user data
        $tempUserData = $this->temporaryUserService->getTemporaryUser($data['temp_user_id']);
        
        if (!$tempUserData) {
            return response()->json([
                'success' => false,
                'message' => 'Registration session expired. Please register again.'
            ], 422);
        }

        // Create the actual user in database
        $user = User::create($tempUserData);

        // Assign default role
        if (!$user->hasRole('customer')) {
            $user->assignRole('customer');
        }

        // Set email as verified
        $user->email_verified_at = Carbon::now();
        $user->save();

        // Log user registration
        activity()
            ->causedBy($user)
            ->performedOn($user)
            ->withProperties([
                'email' => $user->email,
                'full_name' => $user->full_name,
            ])
            ->log('User registered and verified');

        // Cleanup temporary data
        $this->temporaryUserService->removeTemporaryUser($data['temp_user_id']);
        $this->temporaryUserService->removeOtpForTempUser($data['temp_user_id']);

        // Issue token after verification
        $token = $user->createToken('api')->plainTextToken;

        $userData = $user->only([
            'id', 'full_name', 'email', 'phone', 'profile_picture'
        ]);
        $userData['role'] = $user->roles->first()->name ?? 'customer';

        return response()->json([
            'success' => true,
            'message' => 'Registration completed successfully.',
            'data' => [
                'user' => $userData,
                'token' => $token,
            ],
        ], 200);
    }

    /**
     * POST /resend-otp
     */
    public function resendOtp(Request $request)
    {
        $data = $request->validate([
            'temp_user_id' => 'required|string',
        ]);

        // Check if temporary user data exists
        if (!$this->temporaryUserService->hasTemporaryUser($data['temp_user_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Registration session expired. Please register again.'
            ], 422);
        }

        // Get temporary user data to get email
        $tempUserData = $this->temporaryUserService->getTemporaryUser($data['temp_user_id']);
        
        if (!$tempUserData) {
            return response()->json([
                'success' => false,
                'message' => 'Registration session expired. Please register again.'
            ], 422);
        }

        // Generate new OTP
        $otp = (string) random_int(100000, 999999);
        $this->temporaryUserService->storeOtpForTempUser($data['temp_user_id'], $otp);

        // Send new OTP email
        Mail::to($tempUserData['email'])->send(new OtpMail($otp));

        return response()->json([
            'success' => true,
            'message' => 'A new OTP has been sent to your email.'
        ], 200);
    }

    /**
     * POST /logout
     */
    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            
            // Log user logout
            activity()
                ->causedBy($user)
                ->performedOn($user)
                ->withProperties([
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ])
                ->log('User logged out');

            $user->currentAccessToken()?->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /me
     */
    public function me(Request $request)
    {
        try {
            $user = $request->user();

            $userData = $user->only([
                'id', 'full_name', 'email', 'phone',
                'profile_picture'
            ]);
            $userData['role'] = $user->roles->first()->name ?? 'customer';

            return response()->json([
                'success' => true,
                'message' => 'User profile retrieved successfully',
                'data' => $userData
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch profile',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
