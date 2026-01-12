Mobile Authentication Guide
===========================

This document consolidates every authentication option currently exposed by the Toonga backend for consumer/mobile applications. Use it as the single reference when wiring Flutter, React Native, or other mobile clients.

Base URLs
---------
- **Development:** `http://127.0.0.1:8000`
- **Production:** `https://toonga.app/`
- **API Root:** append `/api` to the base when calling the JSON API (e.g., `https://toonga.app/api/auth/login`).
- Always send `Accept: application/json`. Protected endpoints require `Authorization: Bearer <SANCTUM_TOKEN>`.

Token Handling
--------------
Laravel Sanctum issues the bearer token returned by the login endpoints below.

1. Store tokens only inside platform-secure storage (e.g., `flutter_secure_storage`, Android Keystore, iOS Keychain).
2. Add the token to every subsequent authenticated request in the `Authorization` header.
3. Call `POST /api/auth/logout` when a user signs out to revoke the current token server-side.

Flows Overview
--------------
| Flow | Endpoint(s) | Notes |
| ---- | ----------- | ----- |
| OTP (email code) login/registration | `POST /api/auth/send-code`, `POST /api/auth/verify-code` | Preferred when you want passwordless login or a fast onboarding funnel. |
| Password login | `POST /api/auth/login` | Requires the user to already have a password on file. |
| Remembered session/context | `GET /api/auth/me` | Use to refresh the user object when the app boots. |
| Profile updates | `POST /api/auth/update-profile` | Multipart form submission; keeps the current session valid. |
| Logout | `POST /api/auth/logout` | Revokes the current Sanctum token. |
| Password reset (forgot/reset) | `POST /forgot-password`, `POST /reset-password` | Web routes that still expect CSRF tokens; see “Password Reset” below for mobile usage strategies. |

OTP Login
---------
1. **Send the code**
   - `POST /api/auth/send-code`
   - Body: `{"email": "user@example.com"}`
   - Responses:
     - `200 { "message": "Verification code sent" }`
     - `429 { "message": "...wait...", "retry_after": <seconds> }` when throttled (≈60 s window).
2. **Verify the code**
   - `POST /api/auth/verify-code`
   - Body: `{"email":"user@example.com","code":"123456","name?":"Display Name","password?":"optional-strict-password"}`
   - If the user is new, include `name` (required on first login) and optionally `password` to let them reuse password login later.
   - Success payload: `{"message":"Authentication successful","user":{...},"token":"<SANCTUM_TOKEN>"}`.
3. **Persist the token** returned in step 2 and move the user into the authenticated area of the app.

Password Login
--------------
- `POST /api/auth/login`
- Body: `{"email":"user@example.com","password":"secret123"}`
- Success: `{"message":"Login successful","user":{...},"token":"<SANCTUM_TOKEN>"}`.
- Errors:
  - `422` with validation details when payload is malformed.
  - `401` when the credentials are invalid.
- After obtaining the token, follow the same storage and header rules described under “Token Handling”.

Me Endpoint (Session Refresh)
-----------------------------
- `GET /api/auth/me` with the bearer token reloads the canonical user profile (`200` returns the user JSON). Use this on cold app start to verify the token is still valid. `401` indicates the token expired or was revoked—redirect the user back to the login flow.

Profile Updates
---------------
- `POST /api/auth/update-profile` (Bearer)
- Content-Type: `multipart/form-data`
- Optional form fields: `name`, `phone`, `bio`, `avatar` (<=2 MB image).
- Response: `{"message":"Profile updated successfully","user":{...}}`.

Logout
------
- `POST /api/auth/logout` (Bearer)
- Response: `{"message":"Logged out successfully"}`. Delete the local token immediately after this call resolves.

Password Reset (Forgot / Reset)
-------------------------------
We currently ship the classic Laravel password reset workflow under the `web` middleware stack:

1. `POST /forgot-password` with form data `{ email: ... }` sends the reset link via email if the email belongs to an **end-user** (`role === user`). Any other role is rejected with `422` and message “Password reset from this page is for customer accounts only.”
2. When the user taps the email link, it opens `/reset-password/{token}?email=...`, showing the Blade page.
3. Submitting the reset form posts to `POST /reset-password` with `token`, `email`, `password`, `password_confirmation` and updates the password via `Password::reset`.

Mobile integration options:
- **Deep link into WebView:** Launch the `/forgot-password` page inside an in-app browser so the user can request a link themselves. Make sure to inject the CSRF token into the hidden `_token` field if you prefill the form.
- **Custom API wrapper (recommended):** Build a thin API controller that proxies to the same broker methods (`Password::sendResetLink`, `Password::reset`) and exposes `/api/password/email` and `/api/password/reset`. Once created, document them next to the other endpoints above and consume them like normal JSON endpoints.

Until that JSON wrapper exists, the safest mobile experience is to rely on OTP login or open the web reset UI via in-app browser tabs.

Error Conventions
-----------------
- `401 Unauthorized`: missing or expired bearer token.
- `422 Validation`: `{ "message": "The given data was invalid.", "errors": { "field": ["reason"] } }`.
- `429 Too Many Requests`: mainly returned by the OTP send endpoint; check `retry_after` seconds.

Testing with cURL
-----------------
```bash
# OTP: send code
curl -X POST "$BASE/api/auth/send-code" \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com"}'

# OTP: verify code (login)
curl -X POST "$BASE/api/auth/verify-code" \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","code":"123456"}'

# Password login
curl -X POST "$BASE/api/auth/login" \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"secret123"}'

# Me endpoint
curl -H "Authorization: Bearer $TOKEN" "$BASE/api/auth/me"

# Logout
curl -X POST "$BASE/api/auth/logout" \
  -H "Authorization: Bearer $TOKEN"
```

Change Log
----------
- **2025-11-21:** Initial version compiled for mobile teams.
