Mobile User API Guide

Overview
- Purpose: Endpoints for the consumer (end‑user) mobile app (Flutter) to authenticate, browse basic data, track orders, and manage profile.
- Auth: Token‑based via Laravel Sanctum (Bearer tokens).
- Style: JSON over HTTPS; use `Accept: application/json`.

Base URL
- Dev: `http://127.0.0.1:8000/api`
- Prod: `https://<your-domain>/api`
- Attach tokens using `Authorization: Bearer <token>` on protected routes.

Authentication
- Send OTP
  - `POST /auth/send-code`
  - Body: `{ "email": "user@example.com" }`
  - 200: `{ "message": "Verification code sent" }`
  - 429: `{ "message": "...wait...", "retry_after": <seconds> }` (throttle ~60s)

- Verify OTP (login/register)
  - `POST /auth/verify-code`
  - Body: `{ "email": "user@example.com", "code": "123456", "name?": "John", "password?": "secret123" }`
  - 200: `{ "message": "Authentication successful", "user": { ... }, "token": "<SANCTUM_TOKEN>" }`

- Password Login
  - `POST /auth/login`
  - Body: `{ "email": "user@example.com", "password": "secret123" }`
  - 200: `{ "message": "Login successful", "user": { ... }, "token": "<SANCTUM_TOKEN>" }`

- Current User
  - `GET /auth/me` (Bearer)
  - 200: `User` JSON

- Update Profile
  - `POST /auth/update-profile` (Bearer)
  - Content-Type: `multipart/form-data`
  - Fields: `name?`, `phone?`, `bio?`, `avatar?` (image, <= 2MB)
  - 200: `{ "message": "Profile updated successfully", "user": { ... } }`

- Logout
  - `POST /auth/logout` (Bearer)
  - 200: `{ "message": "Logged out successfully" }`

Catalog (Public)
- Categories
  - `GET /categories`
  - 200: `[ { "id": 1, "name": "...", ... }, ... ]`

- Vendors
  - `GET /vendors`
  - 200: `[ { "id": 1, "business_name": "...", ... }, ... ]`

Products (Storefront)
- List Products
  - `GET /store/products`
  - Query (all optional):
    - `search` (string)
    - `category_id` (int) or `category_slug` (string)
    - `vendor_id` (int)
    - `min_price` (number), `max_price` (number)
    - `featured` (bool)
    - `sort` in [`newest`, `popular`, `price_asc`, `price_desc`]
    - `per_page` (int, default 20)
  - 200 (pagination):
    - `data[]`: `{ id, name, slug, price, sale_price, currency, image_url, vendor{ id,business_name }, category{ id,name,slug }, rating, reviews_count, in_stock, can_have_cashback, cashback_percentage, can_have_miles, estimated_earned_miles }`

- Product Detail
  - `GET /store/products/{id}`
  - 200: `{ id, name, slug, description, price, sale_price, currency, image_url, images:[{url,title,alt}], vendor{...}, category{...}, rating, reviews_count, in_stock, can_have_cashback, cashback_percentage, can_have_miles, estimated_earned_miles, attributes: { <attribute_id>: <value|option_id|array> } }`
  - 404 if not found or inactive

- Search Suggestions
  - `GET /store/search/suggestions?q=`
  - 200: `{ query, products: [{ id,name,slug,price }], categories: [{ id,name,slug }] }`

Orders (User)
- List Orders
  - `GET /orders` (Bearer)
  - Query: `per_page?` (int, default 15)
  - 200 (Laravel pagination):
    - `data[]`: `{ id, order_number, status, payment_status, total_amount, created_at, vendor{ id, business_name }, items_count }`
    - `current_page`, `last_page`, `per_page`, etc.

- Order Detail
  - `GET /orders/{id}` (Bearer)
  - 200: `{ id, order_number, status, payment_status, subtotal, tax_amount, shipping_amount, discount_amount, total_amount, created_at, vendor{...}, items:[{ product_id, name, sku, price, quantity, total }], payment?:{ id, status, amount, currency, reference_number, method } }`
  - 404 if order not found or not owned by the user

- Create Order (from cart)
  - `POST /orders` (Bearer)
  - Body: `{ items: [{ product_id: number, quantity: number }], notes?: string, billing_address?: object, shipping_address?: object }`
  - Rules: single vendor per order; prices computed server-side
  - 201: `{ message: "Order created", order: { id, order_number, status, payment_status, total_amount, vendor_id, created_at } }`

- Cancel Order
  - `PATCH /orders/{id}/cancel` (Bearer)
  - Only when `status` is `pending` and `payment_status` is not `paid`
  - 200: `{ message: "Order cancelled", order: { id, status, payment_status } }`

Payments (MoMo)
- Initiate Payment for an Order
  - `POST /orders/{order}/pay` (Bearer)
  - Body: `{ "msisdn": "07XXXXXXXX" }` (8–20 chars accepted)
  - 202: `{ "message": "Payment initiated", "payment": { ... } }`

- Payment Status
  - `GET /payments/{payment}/status` (Bearer)
  - 200: `{ "payment": { id, payment_type, status, amount, currency, user, vendor, order, transactions[] } }`

Reels (Optional Content)
- Public (no token): `GET /reels`, `GET /reels/{id}`, `POST /reels/{id}/view`
- Actions (Bearer): `POST /reels/{id}/like`, `POST /reels/{id}/comment`, `POST /reels/{id}/save`
- Note: Alternate paths exist under `/public/reels/*` for legacy web clients; new mobile clients should prefer the canonical `/reels/*` routes above.

Status Reference
- Order `status`: `pending`, `processing`, `shipped`, `delivered`, `completed`, `cancelled`
- Payment `status`: `pending`, `processing`, `completed`, `failed`, `cancelled`

Errors
- 401 Unauthorized: missing/invalid token
- 422 Validation: `{ "message": "The given data was invalid.", "errors": { "field": ["..."] } }`
- 429 Too Many Requests: OTP resend throttle (`retry_after` seconds)

cURL Examples
- Send OTP
  - `curl -X POST "$BASE/api/auth/send-code" -H "Content-Type: application/json" -d '{"email":"user@example.com"}'`

- Verify OTP
  - `curl -X POST "$BASE/api/auth/verify-code" -H "Content-Type: application/json" -d '{"email":"user@example.com","code":"123456"}'`

- List Orders
  - `curl -H "Authorization: Bearer $TOKEN" "$BASE/api/orders?per_page=20"`

- Order Detail
  - `curl -H "Authorization: Bearer $TOKEN" "$BASE/api/orders/123"`

- Initiate Payment
  - `curl -X POST "$BASE/api/orders/123/pay" -H "Authorization: Bearer $TOKEN" -H "Content-Type: application/json" -d '{"msisdn":"0781234567"}'`

- Payment Status
  - `curl -H "Authorization: Bearer $TOKEN" "$BASE/api/payments/456/status"`

Notes
- Always use HTTPS in production.
- Store tokens securely on device (e.g., Flutter `flutter_secure_storage`).
- Mobile does not require CORS; CORS config affects browser apps only.

Changelog
- 2025‑11‑01: Added user order tracking endpoints (`GET /orders`, `GET /orders/{id}`) and hardened route security.
