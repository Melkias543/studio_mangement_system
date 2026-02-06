<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\ChapaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Initiate a payment for a specific booking.
     */
    public function initiatePayment(Booking $booking, Request $request, ChapaService $chapaService)
    {
        // authorization logic to ensure the authenticated user owns this booking.
        if ($booking->user_id !== $request->user()->id) {
            abort(403, 'You are not authorized to pay for this booking.');
        }
        //Generate a unique reference for the transaction.
        $tx_ref = 'sms-' . Str::uuid();

        // Create a new "pending" payment record in the database.
        $payment = $booking->payments()->create([
            'id' => Str::uuid(),
            'amount' => $booking->total_price,
            'status' => 'pending',
            'transaction_reference' => $tx_ref,
        ]);

        // 3. Prepare the data payload required by Chapa's API.
        $chapaData = [
            'amount' => (string) $booking->total_price,
            'currency' => 'ETB',
            'email' => $request->user()->email,
            'first_name' => $request->user()->full_name,
            'last_name' => 'Customer', // A placeholder, as last_name is required by chapa
            'tx_ref' => $tx_ref,
            'callback_url' => secure_url(route('webhooks.chapa', [], false)),
            'return_url' => 'https://your-frontend-domain.com/booking/success', //Todo Frontend URL succeess page after payment
            'customization' => [
                //Title must be short (max 16 chars)
                'title' => 'Studio Booking',
                //Description must be short (max 50 chars) and simple
                'description' => 'Payment for services',
            ]
        ];

        //  Call the ChapaService to get the payment URL.
        $chapaResponse = $chapaService->initializeTransaction($chapaData);

        // Check if the API call was successful.
        if ($chapaResponse && $chapaResponse['status'] === 'success') {
            // Return the checkout URL to the frontend.
            return response()->json([
                'checkout_url' => $chapaResponse['data']['checkout_url'],
            ]);
        }

        Log::error('Chapa API call failed:', [
            'chapa_response' => $chapaResponse
        ]);

        // Handle failure.
        return response()->json(['message' => 'Could not initiate payment.'], 500);
    }
}
