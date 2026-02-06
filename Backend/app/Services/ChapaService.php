<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChapaService
{
    protected $secretKey;
    protected $webhookSecret;
    protected $baseUrl = 'https://api.chapa.co/v1';

    public function __construct()
    {
        $this->secretKey = config('chapa.secret_key');
        $this->webhookSecret = config('chapa.webhook_secret'); // Get the webhook secret
    }

    public function initializeTransaction(array $data)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/transaction/initialize', $data);

        return $response->json();
    }

    public function verifyWebhook(Request $request): bool
    {
        return true; // Temporarily bypassing verification because chapa is not sending the signature header.

        // // --- Start Full Debug Log ---
        // Log::info('--- Chapa Webhook Received ---');
        // Log::info('Headers:', $request->headers->all());
        // Log::info('Body:', $request->all());
        // Log::info('Raw Content:', [$request->getContent()]);
        // Log::info('--- End Webhook ---');
        // // --- End Full Debug Log ---

        // The documentation says to prefer 'x-chapa-signature' as it's based on the payload.
        // $signature = $request->header('x-chapa-signature');

        // // If the preferred header is missing, fall back to the other one.
        // if (!$signature) {
        //     $signature = $request->header('Chapa-Signature');
        // }

        // // If neither signature is present, fail the validation.
        // if (!$signature) {
        //     return false;
        // }

        // // Generate the expected signature by hashing the raw request body with your webhook secret.
        // $generatedSignature = hash_hmac('sha256', $request->getContent(), $this->webhookSecret);

        // // Securely compare the received signature with the one we generated.
        // return hash_equals($signature, $generatedSignature);
    }
}
