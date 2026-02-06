# OTP Verification API Testing Guide

## Server Status
✅ Laravel server is running on: `http://127.0.0.1:8000`

## API Endpoints

### 1. User Registration (with OTP)
```bash
POST http://127.0.0.1:8000/api/register
Content-Type: application/json

{
    "full_name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+1234567890"
}
```

**Expected Response:**
```json
{
    "success": true,
    "message": "Registration initiated. Please verify the OTP sent to your email.",
    "data": {
        "temp_user_id": "temp_1234567890.1234567890",
        "email": "john@example.com"
    }
}
```

### 2. Verify OTP
```bash
POST http://127.0.0.1:8000/api/verify-otp
Content-Type: application/json

{
    "temp_user_id": "temp_1234567890.1234567890",
    "code": "123456"
}
```

**Expected Response:**
```json
{
    "success": true,
    "message": "Registration completed successfully.",
    "data": {
        "user": {
            "id": "uuid-here",
            "full_name": "John Doe",
            "email": "john@example.com",
            "phone": "+1234567890",
            "profile_picture": null,
            "role": "customer"
        },
        "token": "sanctum-token-here"
    }
}
```

### 3. Resend OTP
```bash
POST http://127.0.0.1:8000/api/resend-otp
Content-Type: application/json

{
    "temp_user_id": "temp_1234567890.1234567890"
}
```

**Expected Response:**
```json
{
    "success": true,
    "message": "A new OTP has been sent to your email."
}
```

### 4. Login (After Verification)
```bash
POST http://127.0.0.1:8000/api/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

**Expected Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": "uuid-here",
            "full_name": "John Doe",
            "email": "john@example.com",
            "phone": "+1234567890",
            "role": "customer"
        },
        "token": "sanctum-token-here"
    }
}
```

## Testing with cURL

### Register User
```bash
curl -X POST http://127.0.0.1:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "full_name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+1234567890"
  }'
```

### Verify OTP
```bash
curl -X POST http://127.0.0.1:8000/api/verify-otp \
  -H "Content-Type: application/json" \
  -d '{
    "temp_user_id": "YOUR_TEMP_USER_ID_HERE",
    "code": "YOUR_OTP_CODE_HERE"
  }'
```

## Email Configuration

Make sure your `.env` file has proper mail settings:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="Studio Booking System"
```

## Features

✅ **6-digit random OTP codes**
✅ **10-minute OTP expiration time**
✅ **30-minute registration session expiration**
✅ **Automatic cleanup of used/expired OTPs**
✅ **Email verification required before login**
✅ **Professional email template**
✅ **Proper validation and error handling**
✅ **UUID-based user and OTP IDs**

## Frontend Integration Flow

1. **Registration Form** → Call `/api/register`
2. **Show OTP Input** → Use `temp_user_id` from registration response
3. **OTP Verification** → Call `/api/verify-otp` with temp_user_id and code
4. **Resend Option** → Call `/api/resend-otp` if needed
5. **Auto Login** → User is automatically logged in after successful verification (no need for separate login call)

## Error Responses

### Invalid OTP
```json
{
    "success": false,
    "message": "Invalid code."
}
```

### Expired OTP
```json
{
    "success": false,
    "message": "Code has expired."
}
```

### Unverified Login Attempt
```json
{
    "success": false,
    "requires_otp": true,
    "message": "Please verify your email with the OTP sent to you."
}
```
