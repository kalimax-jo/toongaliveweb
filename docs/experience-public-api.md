# Experience Public API (Draft)

Purpose
- Public + authenticated API for mobile apps and web (experience discovery and booking).
- This document is the source of truth before implementation.

Base
- Base URL: `/api`
- Auth: Bearer token for user actions (booking, hold, pay). Public endpoints require no auth.
- Response format: JSON, UTF-8.

Status
- ✅ = already exists
- 🟡 = partially exists (admin-only or internal)
- ❌ = to implement

---

## 1) Public Discovery (no auth)

### 1.1 Experience Landing
- GET `/api/public/experience-landing` ✅
  - Purpose: landing data for web home / experience category.

### 1.2 Experiences list
- GET `/api/experiences` ✅
  - Query:
    - `q`, `location`, `type`, `vibe`, `min_price`, `max_price`, `date`
    - `page`, `per_page`
  - Response: list of published experiences.

### 1.3 Experience detail
- GET `/api/experiences/{id}` ✅
  - Response: experience core + vendor summary + type + vibes + policy + gallery.

### 1.4 Experience slots
- GET `/api/experiences/{id}/slots` ✅
  - Query: `from`, `to`
  - Response: available slots + capacity summary.

### 1.5 Experience add-ons
- GET `/api/experiences/{id}/addons` ✅
  - Response: active add-ons for experience.

### 1.6 Experience categories/tags
- GET `/api/experience/categories` ✅
  - Response: occasions + curated days.

### 1.7 Experience types & vibes
- GET `/api/experience/types` ✅
- GET `/api/experience/vibes` ✅

---

## 2) Table-based availability (no auth)

### 2.1 Available tables by slot
- GET `/api/experiences/{id}/available-tables?slot_id=...&guests_count=...` ✅

---

## 3) Booking Flow (requires auth)

### 3.1 Create booking (slot-based)
- POST `/api/experience-bookings` ✅
  - Body:
    - `experience_id`, `slot_id`, `guests_count`
    - `addons`: [{ addon_id, qty }]
  - Response: booking + slot hold expiry.

### 3.2 Create booking (table-based)
- POST `/api/experience-bookings` ✅
  - Body:
    - `experience_id`, `slot_id`, `guests_count`, `table_id`
  - Response: booking + slot hold + table hold expiry.

### 3.3 Pay booking
- POST `/api/experience-bookings/{id}/pay/momo` ✅
- POST `/api/experience-bookings/{id}/pay/wallet` ✅
  - Body:
    - provider payload (momo/card)
  - Response: payment initiation or payment status.

### 3.4 Booking status
- GET `/api/experience-bookings/{id}` ✅
  - Response: booking, payment, ticket, table assignment.

### 3.5 Cancel booking
- POST `/api/experience-bookings/{id}/cancel` ✅
  - Response: cancellation + policy result.

---

## 4) Tickets (requires auth)

### 4.1 User tickets
- GET `/api/experience-tickets` ✅
  - Response: list of tickets for user.

### 4.2 Ticket detail
- GET `/api/experience-tickets/{id}` ✅
  - Response: ticket + booking summary + table info.

---

## 5) Data Contracts (suggested)

### Experience (summary)
```
{
  "id": 1,
  "title": "Sunset Dinner",
  "location_name": "Kigali",
  "base_price": 15000,
  "currency": "RWF",
  "cover_media_url": "...",
  "booking_mode": "table",
  "vendor": { "id": 4, "name": "..." },
  "type": { "id": 2, "name": "Dining" },
  "vibes": [{ "id": 3, "name": "Romantic" }]
}
```

### Booking (summary)
```
{
  "id": 10,
  "booking_ref": "EXPB-XXXX",
  "status": "paid",
  "experience_id": 1,
  "slot_id": 5,
  "guests_count": 2,
  "total": 15000,
  "currency": "RWF"
}
```

---

## 6) Notes
- All public endpoints should only return `status = published` experiences.
- Table selection is required only when `booking_mode = table`.
- Slot holds and table holds expire after ~10 minutes.
- Use standard pagination for lists (`page`, `per_page`).

---

## 7) Events & Ratings (requires auth)

### 7.1 Log user events
- POST `/api/experience-events` ✅
  - Body:
    - `experience_id`, `event_type`
    - `rating_value` (only for `rate`)

### 7.2 Ratings
- Ratings are recorded via `experience-events` with `event_type=rate`.

---

## 8) Personalized Feed (requires auth)

### 8.1 Personalized feed
- GET `/api/experience-feed` ✅
  - Query: `limit` (default 20)
  - Response: mixed feed using preference scores + trending.

---

## 9) Booking Payment Status (requires auth)

### 9.1 Payment status
- GET `/api/experience-bookings/{id}/payment-status` ✅
