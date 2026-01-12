# Payments and Cashback Flow

This documents how payments with cashback are handled end to end, including MTN MoMo collection/disbursement and internal splits.

## Roles
- **Customer**: pays for an order via mobile money (MTN MoMo) or other enabled methods.
- **Toonga**: merchant of record; collects funds, orchestrates splits, and triggers payouts.
- **Vendor**: receives their share after fees/commissions.
- **Cashback recipient**: the customer (or specified wallet) that receives cashback.

## Key Components
- `app/Services/MtnMomoService.php`, `MomoTokenService`, `Momo/CollectionClient`, `Momo/DisbursementClient`: MTN MoMo APIs for collection (request-to-pay) and disbursement.
- `app/Services/Payments/MomoPaymentService.php`: orchestrates request-to-pay, status checks, callback handling.
- `app/Http/Controllers/Api/PaymentController.php`: public API endpoints `/api/momo/pay`, `/api/momo/status/{reference}`, `/api/momo/callback`.
- `config/services.php` → `momo` config: base_url, environment, auth/user_id/api_key/primary_key, callback_url, currency, simulate_success, and disbursement keys.
- Data:
  - `payments` table (implied by Payment models).
  - `user_momo_accounts`, `vendor_momo_accounts`: store payout MSISDNs.
  - Orders reference payments; tickets/products reference offers.
- Admin tools: `/admin/tools/momo-test`, `/admin/tools/momo-simulator` for sandbox/testing.

## High-Level Payment Flow (Customer → Toonga)
1) Customer confirms order (e.g., ticket purchase) and chooses payment method (MoMo).
2) Backend calls `MomoPaymentService::initiatePayment` → `requestToPay` via `CollectionClient`.
3) Customer approves on handset; MoMo calls our callback `/api/momo/callback` or we poll `/api/momo/status/{reference}`.
4) On success:
   - Payment marked paid; order marked paid.
   - Inventory/seats decremented; seats marked sold if seat-map.
   - Commission/vendor share/cashback are calculated (product commission takes precedence over vendor; else default).
   - Payout jobs for vendor share and cashback are queued for disbursement.
5) On failure/timeout: payment marked failed; order remains unpaid; seats released if held.

## Splits and Cashback
After a successful payment:
- **Platform commission**: retained by Toonga; implemented as a percentage split against the line item/order (check commission settings per product/vendor).
- **Vendor share**: the remainder after commission/fees (price × qty − commission − fees).
- **Cashback**: percentage (or fixed) granted back to the customer (or wallet). Implemented in jobs like `ProcessCashbackPayout` and reward flows (miles) for orders.
- **Miles/Rewards**: see `ProcessCashbackPayout`, `RewardMilesForOrder`, and rewards settings for how miles/cashback are triggered and recorded.

## Disbursement (Toonga → Vendor/Customer for cashback)
- Uses `DisbursementClient` with `services.momo.disbursement.*` config.
- Jobs: `ProcessVendorPayout`, `ProcessCashbackPayout` send MoMo transfers to `vendor_momo_accounts` or `user_momo_accounts`.
- Tokens cached via `MomoTokenService`; warmed hourly by `momo-token-warmup` console job.
- Simulation: `services.momo.simulate_success` can bypass actual API calls in non-production.

## Error Handling & Logging
- Collection errors logged with prefixes like `momo.collection.*`, `momo.request_to_pay_failed`, etc.
- Disbursement errors logged with `momo.vendor_payout_failed`, `momo.cashback_payout_failed`, etc.
- Callback edge cases logged (`momo.callback_missing_identifiers`, `momo.callback_order_missing`).
- Admin simulator pages provide manual testing and visibility.

## Configuration Checklist
Set in `.env` or `config/services.php`:
- `MOMO_BASE_URL`, `MOMO_ENVIRONMENT` (sandbox/production)
- `MOMO_PRIMARY_KEY`, `MOMO_USER_ID`, `MOMO_API_KEY`, `MOMO_AUTH`, `MOMO_CURRENCY`
- Disbursement: `MOMO_DISBURSEMENT_BASE_URL`, `MOMO_DISBURSEMENT_PRIMARY_KEY`, `MOMO_DISBURSEMENT_USER_ID`, `MOMO_DISBURSEMENT_API_KEY`, `MOMO_DISBURSEMENT_AUTH`
- `MOMO_CALLBACK_URL` (publicly reachable for MTN callbacks)
- `MOMO_SIMULATE_SUCCESS=true` for local testing
- Ensure vendor/user MoMo accounts are populated for payouts.

## Customer Journey (cashback-aware)
1) Browse offer/ticket → add to cart/checkout.
2) Pay via MoMo → request-to-pay initiated.
3) On MoMo success callback → order paid; seats/inventory confirmed.
4) Platform computes commission; vendor share recorded for payout.
5) Cashback/miles computed and queued for payout/credit.
6) Disbursement jobs send vendor share and cashback to respective MoMo accounts (or mark for manual payout if not configured).
7) Customer receives ticket/receipt; vendor sees paid order; Toonga retains commission.

## Notes / Gaps to verify
- Commission rules: priority is product commission_rate → vendor commission_rate → default setting. Confirm where defaults are managed and any category override.
- Cashback rules: confirm trigger, percentage/amount, and wallet model (immediate MoMo payout vs internal wallet credit).
- Idempotency: ensure callbacks/status checks won’t double-payout; jobs appear to check state but confirm in Payment model.
- Seat hold/release: ensure failed/expired payments release held seats for seat-map tickets.
