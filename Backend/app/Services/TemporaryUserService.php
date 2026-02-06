<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TemporaryUserService
{
    protected $cachePrefix = 'temp_user_';
    protected $expirationMinutes = 30; // Extended for testing - OTP expires in 10 minutes, give extra 20 minutes for cleanup

    /**
     * Store temporary user data before OTP verification
     */
    public function storeTemporaryUser(array $userData): string
    {
        $tempUserId = uniqid('temp_', true);
        
        // Hash the password before storing
        $userData['password'] = Hash::make($userData['password']);
        
        // Store in cache with expiration
        Cache::put(
            $this->cachePrefix . $tempUserId,
            $userData,
            now()->addMinutes($this->expirationMinutes)
        );

        return $tempUserId;
    }

    /**
     * Retrieve temporary user data
     */
    public function getTemporaryUser(string $tempUserId): ?array
    {
        return Cache::get($this->cachePrefix . $tempUserId);
    }

    /**
     * Remove temporary user data
     */
    public function removeTemporaryUser(string $tempUserId): bool
    {
        return Cache::forget($this->cachePrefix . $tempUserId);
    }

    /**
     * Check if temporary user data exists
     */
    public function hasTemporaryUser(string $tempUserId): bool
    {
        return Cache::has($this->cachePrefix . $tempUserId);
    }

    /**
     * Store OTP for temporary user
     */
    public function storeOtpForTempUser(string $tempUserId, string $otp): void
    {
        $otpKey = $this->cachePrefix . 'otp_' . $tempUserId;
        Cache::put($otpKey, $otp, now()->addMinutes(10)); // OTP expires in 10 minutes
    }

    /**
     * Verify OTP for temporary user
     */
    public function verifyOtpForTempUser(string $tempUserId, string $otp): bool
    {
        $otpKey = $this->cachePrefix . 'otp_' . $tempUserId;
        $storedOtp = Cache::get($otpKey);
        
        if (!$storedOtp) {
            return false;
        }

        return hash_equals($storedOtp, $otp);
    }

    /**
     * Remove OTP for temporary user
     */
    public function removeOtpForTempUser(string $tempUserId): bool
    {
        $otpKey = $this->cachePrefix . 'otp_' . $tempUserId;
        return Cache::forget($otpKey);
    }

    /**
     * Clean up expired temporary user data (can be called by a scheduled job)
     */
    public function cleanupExpiredData(): int
    {
        // This would require a more sophisticated approach in production
        // For now, we rely on cache TTL to handle expiration
        return 0;
    }
}
