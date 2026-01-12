# User Miles API

This document describes the public/mobile-friendly endpoints that surface the `miles` balance, history, and redemption actions for shoppers.

## Concept
- Miles are earned automatically when shoppers pay for tickets/products that support rewards. The earnings are computed using the `MilesService`, the `miles_conversion_rate`/`miles_to_currency_rate` settings, and the `RewardMilesForOrder` job (`app/Jobs/RewardMilesForOrder.php`) which is queued by `MomoPaymentService`.
- Each user has a `user_miles` record (`total_miles`, `available_miles`, `used_miles`, `expired_miles`) and per-earning `miles_transactions` entries with FIFO tracking.
- Miles can be redeemed against partner offers (managed in `PartnerOffer`), transferred into cashback, or used for internal reward campaigns.

## Authentication
- Most endpoints require a valid Sanctum token (`Authorization: Bearer <token>`). Non-authenticated endpoints are noted per section.

## 1. GET `/api/account/overview`

- **Purpose**: Provides the dashboard payload that includes the shopper's `miles` summary and the latest transaction history.
- **Auth**: Required (`auth:sanctum` middleware).
- **Response extract**:
  ```json
  {
    "miles": {
      "total": 1200,
      "available": 1150,
      "used": 50,
      "history": [
        {
          "id": 42,
          "type": "order",
          "amount": 500,
          "description": "Cashback miles for Order #1005",
          "balance_after": 1150,
          "created_at": "2025-12-01T10:24:01.000Z"
        },
        ...
      ]
    }
  }
  ```
- **Usage tips**:
  - The `history` array is already limited (10 most recent entries) and sorted descending by `created_at`.
  - Use the `total`/`available` fields for badge counts while showing `history` rows as a timeline.

## 2. GET `/api/store/offers`

- **Purpose**: Lists current partner offers that shoppers can unlock via miles.
- **Auth**: _Optional_. Public endpoint but hitting it with an authenticated request allows the UI to highlight redemption status.
- **Payload basics** (paginated):
  ```json
  {
    "offers": {
      "current_page": 1,
      "data": [
        {
          "id": 7,
          "title": "VIP Beach Access",
          "miles_required": 500,
          "description": "...",
          "quantity_available": 20,
          "quantity_redeemed": 5,
          "is_expiring_soon": false,
          "is_expired": false,
          "partner_name": "Lagoon Resorts",
          "partner_logo": "https://...",
          ...
        },
        ...
      ]
    }
  }
  ```
- **Notes**:
  - The `miles_required` value should be compared to the shopper's `available` miles before redemption.
  - `is_expiring_soon` / `is_expired` help visually signal urgency.
  - Although `quantity_available` may be `null` (unlimited), redemption will still fail once `quantity_redeemed >= quantity_available`.

## 3. POST `/api/store/offers/{offerId}/redeem`

- **Purpose**: Deducts `miles_required` from the shopper and reserves one unit of the selected offer.
- **Auth**: Required (`auth:sanctum`).
- **Path parameters**:
  - `offerId` → numeric ID of the `PartnerOffer`.
- **Request body**: _(empty)_; the server infers the user from the Sanctum token.
- **Success response**:
  ```json
  {
    "message": "Offer redeemed successfully",
    "offer_id": 7,
    "remaining": 14
  }
  ```
- **Failure cases**:
  - `401 Unauthorized` → token missing/expired.
  - `409 Conflict` → `quantity_available` exhausted.
  - `400 Bad Request` → insufficient miles or redemption logic failed.
  - `500 Internal Server Error` → unexpected failures (Marketplace logs `Offer redemption failed`).
- **Server-side flow**:
  - Locks the `PartnerOffer` row (`lockForUpdate`) and checks availability.
  - Calls `MilesService::redeemMiles` to run FIFO deductions and update both `miles_transactions` and `user_miles`.
  - Increments `quantity_redeemed` and deactivates the offer when depleted.

## 4. Background / Other APIs

- **Miles awarding**:
  - After a successful MoMo payment, `MomoPaymentService` calculates miles using `Setting::get('miles_conversion_rate')` and (`RewardMilesForOrder` job if configured) and calls `MilesService::addMiles`.
  - Manual adjustments (admin only) happen through `/api/admin/rewards/add-miles`, `/deduct-miles`, and `/rewards/expire-miles`. They require admin credentials.
- **Miles conversions**:
  - Settings keys: `miles_conversion_rate` (RWF to miles) and `miles_to_currency_rate` (value of 1 mile in RWF). Use them to mirror in-app calculators.

## 5. Tips for Mobile UI

- Cache the `miles.available` value to disable “Redeem” buttons when supply is insufficient.
- When redemption succeeds, refresh the `/api/account/overview` payload to get the latest balance/history.
- Show the `history` timeline with `description` and `created_at`, emphasizing the `type` (`order`, `offer`, `cashback`, etc.).
- Provide feedback (modals/toasts) for 400/409 responses so users know why a redemption failed.

