<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ChapaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Payment;
use App\Models\PaymentEvent;

class WebhookController extends Controller
{
    public function handleChapa(Request $request, ChapaService $chapaService)
    {

        // SECURITY: Verify the webhook signature (to be implemented in ChapaService)
        if (!$chapaService->verifyWebhook($request)) {
            Log::warning('Invalid Chapa webhook signature received.');
            abort(403, 'Invalid signature');
        }

        //  Process the event 
        $payload = $request->all();

        // Check for 'rtx_ref' first, then fall back to 'reference'
        $transactionReference = $payload['trx_ref'] ?? $payload['reference'] ?? null;

        if (!$transactionReference) {
            // If no reference is found, log an error and stop
            Log::error('Webhook received without a transaction reference.', $payload);
            return response()->json(['status' => 'failed', 'message' => 'No transaction reference found.'], 400);
        } {
            //  Check for duplicate events
            if (PaymentEvent::where('transaction_reference', $transactionReference)->exists()) {
                Log::info('Duplicate webhook received for reference: ' . $transactionReference);
                return response()->json(['status' => 'success']);
            }

            // Use a database transaction to ensure data integrity
            DB::transaction(function () use ($payload, $transactionReference) {
                // Find the payment using the unique transaction reference
                $payment = Payment::where('transaction_reference', $transactionReference)->firstOrFail();
                PaymentEvent::create([
                    'payment_id' => $payment->id,
                    'event_type' => $payload['status'],
                    'raw_payload' => $payload,
                    'transaction_reference' => $transactionReference, // Add reference to PaymentEvent model/migration
                    'received_at' => now(),
                ]);

                // Update the payment status based on the webhook status
                if ($payload['status'] === 'success') {
                    $payment->status = 'success';
                    $payment->save();

                    // Update the associated booking status
                    $booking = $payment->booking;
                    $booking->status = 'confirmed';
                    $booking->save();
                } else {
                    // Handle other statuses like 'failed'
                    $payment->status = 'failed';
                    $payment->save();
                }
            });


            // Return a 200 OK response to Chapa to acknowledge receipt
            return response()->json(['status' => 'success']);
        }
    }
}
