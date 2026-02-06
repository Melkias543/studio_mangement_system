
<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\StudioController;
// use App\Http\Controllers\EquipmentController;

Route::view('/', 'welcome');


// // / ----------- Studio Routes -----------
//     Route::get('api/studios/', [StudioController::class, 'index']);         // Get all studios
//     Route::get('api/studios/{id}', [StudioController::class, 'show']);     // Get single studio
//     Route::post('api/studios/', [StudioController::class, 'store']);       // Create studio
//     Route::put('api/studios/{id}', [StudioController::class, 'update']);   // Update studio
//     Route::delete('api/studios/{id}', [StudioController::class, 'destroy']); // Delete studio


// // ----------- Equipment Routes -----------
// Route::prefix('api/equipments')->group(function () {
//     Route::get('/', [EquipmentController::class, 'index']);         // Get all equipments
//     Route::get('/{id}', [EquipmentController::class, 'show']);     // Get single equipment
//     Route::post('/', [EquipmentController::class, 'store']);       // Create equipment
//     Route::put('/{id}', [EquipmentController::class, 'update']);   // Update equipment
//     Route::delete('/{id}', [EquipmentController::class, 'destroy']); // Delete equipment
// });
// */



// use App\Models\User;
// use App\Models\Studio;
// use App\Models\Booking;
// use App\Models\Schedule;
// use Illuminate\Support\Facades\Route;
// use Illuminate\Support\Facades\Artisan;

// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// */

// // A simple homepage to confirm the site is running
// Route::get('/', function () {
//     return ['status' => 'API server is running correctly'];
// });

// // A temporary route to create a full set of sample data for API testing
// Route::get('/create-sample-data', function () {
//     // 1. Reset the database to start clean
//     // 1. Reset the database to start clean
//     Artisan::call('migrate:fresh');

//     // 2. Create a customer with a specific, valid email
//     $customer = User::factory()->create([
//         'email' => 'abebech_bekele@gmail.com',
//     ]);

//     // 3. Create a booking and assign it to our new customer
//     $booking = Booking::factory()->create([
//         'user_id' => $customer->id,
//         'status' => 'pending',
//         'total_price' => 2500.00,
//     ]);

//     // 4. Generate an API token for that customer
//     $token = $customer->createToken('test-token')->plainTextToken;

//     // 5. Return the necessary info for Postman testing
//     return response()->json([
//         'message' => 'Sample data and a fresh database have been created.',
//         'customer_email' => $customer->email,
//         'booking_id' => $booking->id,
//         'api_token' => $token,
//     ]);
// });
