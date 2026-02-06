<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\ReviewControllers;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Booking\BookingController;
use App\Http\Controllers\Booking\BookingEquipmentController;
use App\Http\Controllers\Booking\BookingStaffController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\StaffProfileController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\WebhookController;

// Public auth endpoints
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/resend-otp', [AuthController::class, 'resendOtp']);
// List all studios
Route::get('/admin/studios', [StudioController::class, 'index']);
Route::get('/studios/search', [StudioController::class, 'search']);


Route::any('/webhooks/chapa', [WebhookController::class, 'handleChapa'])->name('webhooks.chapa');


// -------------------- BOOKING ROUTES (Added by Booking Module) --------------------

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('bookings')->group(function () {
        Route::get('/debug-auth', [BookingController::class, 'debugAuth']);
        Route::get('/', [BookingController::class, 'index']);
        Route::post('/', [BookingController::class, 'store']);
        Route::get('/{id}', [BookingController::class, 'show']);
        Route::put('/{id}', [BookingController::class, 'update']);
        Route::delete('/{id}', [BookingController::class, 'destroy']);

        Route::patch('/{id}/confirm', [BookingController::class, 'confirm']);
        Route::patch('/{id}/complete', [BookingController::class, 'complete']);
        Route::patch('/{id}/cancel', [BookingController::class, 'cancel']);

        Route::post('/check-availability', [BookingController::class, 'checkAvailability']);

        Route::get('/{bookingId}/equipment', [BookingEquipmentController::class, 'byBooking']);
        Route::post('/{bookingId}/equipment', [BookingEquipmentController::class, 'store']);
        Route::delete('/{bookingId}/equipment/{equipmentId}', [BookingEquipmentController::class, 'destroy']);

        Route::get('/{bookingId}/staff', [BookingStaffController::class, 'byBooking']);
        Route::post('/{bookingId}/staff', [BookingStaffController::class, 'store']);
        Route::delete('/{bookingId}/staff/{staffId}', [BookingStaffController::class, 'destroy']);

        Route::post('/{booking}/payments', [PaymentController::class, 'initiatePayment']);
    });
    // -------------------- END BOOKING ROUTES --------------------

    // Auth endpoints
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    ///review
    Route::Post('/review',       [ReviewControllers::class, 'store']);
    Route::get('/review/{id}',      [ReviewControllers::class, 'show']);
    Route::get('/reviews',         [ReviewControllers::class, 'index']);
    Route::put('/review/{id}',      [ReviewControllers::class, 'update']);
    Route::delete('/review/{id}',      [ReviewControllers::class, 'destroy']);

    // Super Admin routes
    Route::middleware(['role:super_admin'])->group(function () {
        // List all users
        Route::get('/admin/users', [UserController::class, 'index']);
        // Show single user by ID
        Route::get('/admin/users/{id}', [UserController::class, 'show']);
        // Create a new user
        Route::post('/admin/users', [UserController::class, 'store']);
        // Update an existing user
        Route::put('/admin/users/{id}', [UserController::class, 'update']);
        // Assign a Admin to a studio
        Route::patch('/admin/users/{id}/assign-studio', [UserController::class, 'assignStudio']);
        // Unassign a studio from an admin
        Route::patch('/admin/users/{id}/unassign-studio', [UserController::class, 'unassignStudio']);
        // Delete a user
        Route::delete('/admin/users/{id}', [UserController::class, 'destroy']);

        // ----------- Studio Routes -----------
        // Get single studio by ID
        Route::get('/admin/studio/{id}', [StudioController::class, 'show']);
        // Create a new studio
        Route::post('/admin/studio', [StudioController::class, 'store']);
        // Update an existing studio
        Route::put('/admin/studio/{id}', [StudioController::class, 'update']);
        // Delete a studio
        Route::delete('/admin/studio/{id}', [StudioController::class, 'destroy']);

        // ----------- User Block/Unblock Route -----------
        Route::patch('/admin/users/{id}/block', [UserController::class, 'blockUser']);
        Route::patch('/admin/users/{id}/unblock', [UserController::class, 'unblockUser']);
    });

    // Admin and Super Admin routes
    Route::middleware(['role:admin|super_admin'])->group(function () {
        // ----------- Equipment Routes -----------
        // List all equipments
        Route::get('/equipments', [EquipmentController::class, 'index']);
        // Get single equipment by ID
        Route::get('/equipment/{id}', [EquipmentController::class, 'show']);
        // Create a new equipment
        Route::post('/equipment', [EquipmentController::class, 'store']);
        // Update an existing equipment
        Route::put('/equipment/{id}', [EquipmentController::class, 'update']);
        // Delete an equipment
        Route::delete('/equipment/{id}', [EquipmentController::class, 'destroy']);

        // List all staff profiles
        Route::get('/staff-profiles', [StaffProfileController::class, 'index']);
        // Create a new staff profile
        Route::post('/staff-profiles', [StaffProfileController::class, 'store']);
        // Get a single staff profile
        Route::get('/staff-profiles/{id}', [StaffProfileController::class, 'show']);
        // Update a staff profile
        Route::put('/staff-profiles/{id}', [StaffProfileController::class, 'update']);
        // Delete a staff profile
        Route::delete('/staff-profiles/{id}', [StaffProfileController::class, 'destroy']);

        // ----------- Schedule Routes -----------
        // List schedules for a specific studio
        Route::get('/studios/{studio}/schedules', [ScheduleController::class, 'index']);
        // Create a new schedule for a studio
        Route::post('/studios/{studio}/schedules', [ScheduleController::class, 'store']);
        // Bulk create schedules for a studio
        Route::post('/studios/{studio}/schedules/bulk', [ScheduleController::class, 'bulkStore']);
        // Get day of week constants for weekly template
        Route::get('/schedules/day-of-week-constants', [ScheduleController::class, 'getDayOfWeekConstants']);
        // Get a single schedule
        Route::get('/schedules/{schedule}', [ScheduleController::class, 'show']);
        // Update a schedule
        Route::put('/schedules/{schedule}', [ScheduleController::class, 'update']);
        // Delete a schedule
        Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy']);
    });
});
