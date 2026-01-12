# Mobile Payments (MTN MoMo) – API Flow

## Overview
- Payments are tied to orders. Create the order first, then initiate payment.
- MTN MoMo “Request to Pay” is used.
- Auth required (Sanctum cookies or bearer token).
- Server handles callbacks and updates order/payment status; client polls status.

## Endpoints (mobile-friendly)
- `POST /api/momo/pay` — initiate MoMo Request-to-Pay
- `GET /api/momo/status/{reference}` — check RTP status by reference UUID (returned at initiate)
- (Legacy order-tied flow) `POST /api/orders/{order}/pay` and `GET /api/payments/{payment}/status` still exist if you need order-scoped calls.

## Initiate Payment
**Request**
```
POST /api/momo/pay
Content-Type: application/json
Authorization: Bearer <token>   // or Sanctum cookie

{
  "msisdn": "<payer_phone>",    // string, 8–20 chars
  "amount": 17000,              // numeric
  "currency": "RWF"             // optional; defaults to env MOMO_CURRENCY
}
```

**Response (202 on success path)**
```jsonc
{
  "success": true,
  "status": 202,
  "reference_id": "8c6d...uuid",
  "body": { /* MTN response, often empty on 202 */ }
}
```

## Check Payment Status
**Request**
```
GET /api/momo/status/{reference}
Authorization: Bearer <token>   // or session cookie
```

**Response** (MTN payload echoed in `body`)
```jsonc
{
  "success": true,
  "status": 200,
  "reference_id": "8c6d...uuid",
  "body": {
    "amount": "17000.00",
    "currency": "RWF",
    "financialTransactionId": "...",
    "payer": { "partyId": "07...", "partyIdType": "MSISDN" },
    "status": "SUCCESSFUL" // or PENDING / FAILED
  }
}
```

Polling guidance: poll until `status` is `successful` or `failed`, then stop. On `failed`, show the message and allow retry.

## Errors
- 422 on initiate: invalid `msisdn` or missing amount.
- 400/409: order already paid (legacy flow) or invalid state.
- MTN errors: e.g., `{"code":"INVALID_CURRENCY"}` if currency is not supported—use `RWF` in sandbox.
- Network/server errors: retry with backoff; do not duplicate orders.

## Notes
- Amount comes from the order total; description includes the order number.
- Miles/cashback/vendor share are processed server-side when payment completes.
- For MTN sandbox quirks: status `PENDING` may be simulated to `SUCCESSFUL` if enabled in config; the service handles this internally.
