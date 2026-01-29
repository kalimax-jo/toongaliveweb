API Index

Overview
- This document lists all current API endpoints exposed under `/api` grouped by domain.
- Auth is via Laravel Sanctum Bearer tokens for protected routes unless noted.
- Some admin and vendor-portal routes also use the `web` middleware (session cookies).

Auth (public + protected)
- POST `/api/auth/send-code`
- POST `/api/auth/verify-code`
- POST `/api/auth/login`
- GET  `/api/auth/google`
- GET  `/api/auth/google/callback`
- GET  `/api/auth/me` (Bearer)
- POST `/api/auth/update-profile` (Bearer)
- POST `/api/auth/logout` (Bearer)

User (consumer) routes
- Orders
  - GET  `/api/orders` (Bearer)
  - GET  `/api/orders/{id}` (Bearer)
  - POST `/api/orders` (Bearer)
  - POST `/api/orders/{order}/pay` (Bearer)
  - GET  `/api/payments/{payment}/status` (Bearer)
- Storefront products (public)
  - GET `/api/store/products`
  - GET `/api/store/products/{id}`
- Catalog (public)
  - GET `/api/categories`
  - GET `/api/vendors`

Payments
- POST `/api/momo/callback` (MoMo server callback)

Reels (public + protected)
- Canonical
  - GET  `/api/reels`
  - GET  `/api/reels/{id}`
  - POST `/api/reels/{id}/view`
  - POST `/api/reels/{id}/like` (Bearer)
  - POST `/api/reels/{id}/comment` (Bearer)
  - POST `/api/reels/{id}/save` (Bearer)
- Legacy (web frontend compatibility)
  - GET  `/api/public/reels`
  - GET  `/api/public/reels/status`
  - GET  `/api/public/reels/{id}`
  - GET  `/api/public/reels/{id}/comments`
  - POST `/api/public/reels/{id}/view`
  - POST `/api/public/reels/{id}/like` (Bearer)
  - POST `/api/public/reels/{id}/comments` (Bearer)

Vendor (token API)
- Prefix `/api/vendor` (Bearer + `ensure.vendor` role)
  - GET  `/products`
  - POST `/products`
  - GET  `/products/{id}`
  - PUT  `/products/{id}`
  - DELETE `/products/{id}`

Vendor Portal (session SPA)
- Prefix `/api/vendor` (`web` + Bearer + `ensure.vendor`)
  - GET  `/me`
  - GET  `/overview`
  - GET  `/profile`
  - POST `/profile`
  - GET  `/products`
  - POST `/products`
  - GET  `/products/{id}`
  - PUT  `/products/{id}`
  - DELETE `/products/{id}`
  - GET  `/subcategories`
  - GET  `/attributes`
  - GET  `/payments`
  - GET  `/top-products`
  - GET  `/orders/recent`
  - GET  `/orders`

Admin (secured)
- Prefix `/api/admin` (`web` + Bearer + `ensure.admin`)
- Products
  - GET  `/products`
  - GET  `/products/{id}`
  - POST `/products`
  - PUT  `/products/{id}`
  - PUT  `/products/{id}/status`
  - PUT  `/products/{id}/storefront-status`
  - DELETE `/products/{id}`
  - POST `/products/{id}/images`
  - POST `/products/bulk`
- Dashboard & user
  - GET  `/dashboard`
  - GET  `/user`
- Settings
  - GET  `/settings`
  - POST `/settings`
  - POST `/settings/reset`
- Terms
  - GET  `/terms`
  - POST `/terms`
  - PUT  `/terms`
- Categories
  - GET  `/categories`
  - POST `/categories`
  - PUT  `/categories/{category}`
- Subcategories
  - GET    `/subcategories`
  - POST   `/subcategories`
  - PUT    `/subcategories/{subcategory}`
  - DELETE `/subcategories/{subcategory}`
- Attributes
  - GET    `/attributes`
  - POST   `/attributes`
  - PUT    `/attributes/{category_attribute}`
  - DELETE `/attributes/{category_attribute}`
- Vendors
  - GET    `/vendors-simple`
  - POST   `/vendors`
  - GET    `/vendors/{id}`
  - PUT    `/vendors/{id}`
  - PUT    `/vendors/{vendor}/approve`
  - PUT    `/vendors/{vendor}/reject`
  - DELETE `/vendors/{vendor}`
- Contracts
  - GET  `/contracts`
  - PUT  `/contracts/{contract}/approve`
  - PUT  `/contracts/{contract}/reject`
- Orders
  - GET    `/orders`
  - GET    `/orders/{id}`
  - PUT    `/orders/{id}`
  - DELETE `/orders/{id}`
- Offers
  - GET  `/offers`
  - GET  `/offers/history`
  - GET  `/offers/analytics`
  - GET  `/offers/export`
  - GET  `/offers/popular`
  - GET  `/offers/{id}`
  - POST `/offers`
  - POST `/offers/{id}`
  - DELETE `/offers/{id}`
  - POST `/offers/bulk-activate`
- Payments
  - GET  `/payments`
  - GET  `/payments/analytics`
  - GET  `/payments/{id}`
  - POST `/payments/{id}/process`
  - POST `/payments/{id}/cancel`
  - POST `/payments/bulk-process`
  - POST `/payments/cashback`
  - POST `/payments/commission`
  - POST `/payments/vendor-share`
- Rewards
  - GET  `/rewards/settings`
  - POST `/rewards/settings`
  - GET  `/rewards/analytics`
  - GET  `/rewards/users`
  - GET  `/rewards/users-summary`
  - GET  `/users`
  - POST `/rewards/add-miles`
  - POST `/rewards/deduct-miles`
  - GET  `/rewards/transactions`
  - GET  `/rewards/mile-batches`
  - POST `/rewards/expire-miles`
- Social Media
  - GET    `/social-media`
  - POST   `/social-media`
  - PUT    `/social-media/{id}`
  - DELETE `/social-media/{id}`
- Reels Admin
  - GET    `/reels`
  - POST   `/reels`
  - PUT    `/reels/{id}`
  - PUT    `/reels/{id}/toggle-status`
  - POST   `/reels/{id}/approve`
  - POST   `/reels/preview`
  - POST   `/reels/{id}/reject`
  - POST   `/reels/{id}/feature`
  - POST   `/reels/{id}/unfeature`
  - DELETE `/reels/{id}`
- Users Admin
  - GET    `/users`
  - POST   `/users`
  - GET    `/users/{id}`
  - PUT    `/users/{id}`
  - DELETE `/users/{id}`
  - PUT    `/users/{id}/toggle-status`

Misc
- GET `/api/product-categories` (compat endpoint for product categories)
- Local/testing only (guarded):
  - GET `/api/debug/products`
  - GET `/api/debug/categories`
  - GET `/api/test/admin-products`

Experience (public/mobile/web)
- See `docs/experience-public-api.md` (draft)
