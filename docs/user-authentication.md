# User Authentication APIs

This document covers the public/mobile-friendly endpoints used for user registration, login, password reset, and session metadata.

## Overview
- All endpoints live under `/api` and primarily use Sanctum tokens to authenticate clients after login or registration.
- Request/response payloads are JSON. Where applicable, validation errors return `422 Unprocessable Entity` with a `errors` map.
- OTP (code-based) flows are supported for passwordless login or registration verification (`/auth/send-code` + `/auth/verify-code`).

## 1. POST `/api/auth/send-code`
- **Purpose**: Initiates a verification code (OTP) process for login, registration, or password reset requests.
- **Body**:
  ```json
  {
    "phone": "+250720000000",
    "action": "login" // optional: login/register/reset
  }
  ```
- **Response (200)**:
  ```json
  {
    "message": "Verification code sent"
  }
  ```
- **Next step**: Client calls `/auth/verify-code` with the phone and received `code`.

## 2. POST `/api/auth/verify-code`
- **Purpose**: Completes OTP authentication by verifying the code and issuing a Sanctum token.
- **Body**:
  ```json
  {
    "phone": "+250720000000",
    "code": "123456",
    "remember": true
  }
  ```
- **Response**:
  ```json
  {
    "message": "Authenticated",
    "user": {
      "id": 10,
      "name": "Test User",
      "phone": "+250720000000"
    },
    "token": "...sanctum-token..."
  }
  ```
- **Notes**:
  - The `remember` flag controls session lifetime (longer TTL).
  - If the phone number is new, the controller can create a user record before returning the token.

## 3. POST `/api/auth/login`
- **Purpose**: Traditional credential login (email + password).
- **Body**:
  ```json
  {
    "email": "user@example.com",
    "password": "secret!"
  }
  ```
- **Response**:
  ```json
  {
    "token": "...sanctum-token...",
    "user": { ... }
  }
  ```
- **Failures**:
  - `401 Unauthorized` for invalid credentials.
  - `422 Unprocessable Entity` if validation fails.

## 4. POST `/api/auth/password/forgot`
- **Purpose**: Sends a password reset link or code to the user's registered email/phone.
- **Body**:
  ```json
  {
    "email": "user@example.com"
  }
  ```
- **Response**:
  ```json
  {
    "message": "Password reset link sent"
  }
  ```

## 5. POST `/api/auth/password/reset`
- **Purpose**: Finalizes the password reset using the token sent to email/mobile.
- **Body**:
  ```json
  {
    "token": "reset-token",
    "email": "user@example.com",
    "password": "new-password",
    "password_confirmation": "new-password"
  }
  ```
- **Response**:
  ```json
  {
    "message": "Password reset successfully"
  }
  ```

## 6. POST `/api/auth/register`
- **Purpose**: Creates a new shopper account.
- **Body** (example):
  ```json
  {
    "name": "Joshua Manager",
    "phone": "+250720000000",
    "email": "josh@example.com",
    "password": "securePass123"
  }
  ```
- **Response**:
  ```json
  {
    "user": { ... },
    "token": "...sanctum-token..."
  }
  ```
- Email/phone uniqueness enforced; validation returns `422` if conflicts exist.

## 7. GET `/api/auth/me`
- **Purpose**: Returns the currently authenticated user profile.
- **Auth**: Requires `Authorization: Bearer <token>` (Sanctum).
- **Response**:
  ```json
  {
    "id": 10,
    "name": "Test User",
    "email": "user@example.com",
    "phone": "+250720000000",
    "role": "customer",
    ...
  }
  ```

## 8. POST `/api/auth/logout`
- **Purpose**: Revokes the requesting token/session.
- **Auth**: Required.
- **Response**:
  ```json
  {
    "message": "Logged out"
  }
  ```

## Implementation Notes
- Controllers: `App\Http\Controllers\Api\AuthController`.
- Password resets rely on Laravel's `Password` facade and mail configuration.
- Use Sanctum middleware for protected routes (`auth:sanctum`).
- OTP flows are logged under `auth.verification.*` for audit/debugging.
- Mobile clients can also authenticate with Google via `/api/auth/google/mobile`; see below.

## 9. POST `/api/auth/google/mobile`
- **Purpose**: Accepts the Google credential from the native app, reuses the existing Socialite/`/auth/google/callback` user lookup/creation logic, and returns the same Sanctum token + user payload the web flow uses.
- **Body**:
  ```json
  {
    "id_token": "...",       // Google ID token obtained via `google_sign_in`
    "remember": true        // optional, mirrors web remember behavior if needed
  }
  ```
- **Response**:
  ```json
  {
    "message": "Authentication successful",
    "user": { ... },
    "token": "...sanctum-token..."
  }
  ```
- **Notes**:
  - Controller should call `Socialite::driver('google')->stateless()->userFromToken($idToken)` (or similar) to avoid session dependencies, then share the create-or-update user/token logic already in `handleGoogleCallback`.
  - Returning the same payload as email/password and OTP logins lets mobile code (`_handleGoogleSignIn` in `lib/screens/auth/login_screen.dart`) store the token once the backend succeeds and navigate to `/home`.
  - If additional metadata (e.g., `expires_in`) is needed, extend the JSON response consistently so the mobile SDK can consume it.

Let me know if you'd like screenshots, sample SDK snippets, or aggregated auth schema for the mobile README. 
