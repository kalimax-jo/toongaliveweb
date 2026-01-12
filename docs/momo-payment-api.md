# MTN MoMo Payment API

This document summarizes the endpoints mobile clients call when collecting payment via MTN MoMo.

## 1. Initiate Request-to-Pay
- **URL:** `POST /api/momo/pay`
- **Payload:**
  ```json
  {
    "order_id": 123,
    "amount": 25000,
    "msisdn": "250780123456",
    "metadata": { "device_id": "abc-123" }
  }
  ```
- **Response:** contains `reference` / `external_reference` and initial status.
- **Behavior:** backend creates a `Payment`, calls `CollectionClient::requestToPay`, stores `external_reference`, and returns data to the app. Use the `reference` to poll status or show a QR/receipt.

## 2. Poll Payment Status
- **URL:** `GET /api/momo/status/{reference}`
- **Purpose:** fetches latest status (`PENDING`, `SUCCESSFUL`, `FAILED`) from our system (not raw MTN) so the mobile app can refresh the UI.

## 3. Callback Handling (server only)
- **URL:** `POST /api/momo/callback`
- **Called by:** MTN MoMo once payment completes/fails.
- **Payload:** includes `referenceId`, `status`, `financialTransactionId`, etc.
- **What happens:** `MomoPaymentService` marks payment completed/failed, updates order, records commissions/cashbacks, and queues vendor/cashback disbursements.

## 4. Simulation (dev/test)
- Enable `MOMO_SIMULATE_SUCCESS=true` in `.env`.
- Use `/admin/tools/momo-simulator` to trigger simulated callbacks without real MoMo prompts.

## 5. Mobile UX Flow
1. POST `/api/momo/pay` when user confirms order.
2. Display “Waiting for MTN MoMo” screen (optionally show vendor name/amount).
3. Poll `/api/momo/status/{reference}` every few seconds (or rely on push notifications) until status becomes `SUCCESSFUL` or `FAILED`.
4. On success: show ticket/receipt and inform vendor/cashback flows triggered. On failure: allow retry or cancel.

## Notes
- The API must be secured (authenticated user) to prevent fraudulent requests.
- Billing amount and vendor details are computed server-side; do not trust client input.
- After payment success, vendor/cashback payouts are handled asynchronously via jobs (`ProcessVendorPayout`, `ProcessCashbackPayout`).
