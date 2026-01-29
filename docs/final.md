# TOONGA EXPERIENCE MODULE — FULL SYSTEM DOCUMENTATION (MVP + SCALE)
Version: 1.0  
Database: Postgres + Laravel  
Scope: Admin + Mobile/Web Experience flows, booking engine, table booking, personalization.

---

## 0) Big Picture

Experience module is a mini-platform inside Toonga:

**Catalog → Availability → Booking → Payment → Ticket → Validation → Rating → Personalization**

It supports two booking modes:
- **Slot-based** (default)
- **Table-based** (Fine Dining)

---

## 1) Core Entities & Relations

### 1.1 Root Entity: Experiences
`experiences` is the center. Everything connects to it:

- `experiences` → `experience_slots`
- `experiences` → `experience_addons`
- `experiences` → `experience_policy` → `cancellation_policies`
- `experiences` → `experience_bookings`
- `experience_bookings` → `experience_booking_addons`
- `experience_bookings` → `experience_payments`
- `experience_bookings` → `experience_tickets`
- `experiences` → `experience_user_events` (behavior)
- `users` → `experience_user_preference_profiles` (preference cache)
- `experience_popularity_daily` (trending)
- `experience_user_feed_exposures` (anti-repeat/cooldown)

### 1.2 Mandatory Integrity Rules
1. Never hard-delete paid bookings/tickets/payments.
2. Snapshot policy into booking (`policy_snapshot_json`).
3. Snapshot addon prices into booking addons (`unit_price`, `line_total`).
4. Use DB transactions on booking finalization.
5. Payment webhook must be idempotent.

---

## 2) Booking Modes

### 2.1 Slot-based (Default)
Used for:
- Spa, Gym classes, Events, Activities

User reserves:
- Slot + guests_count

Capacity control:
- `experience_slot_holds` + slot capacity counters

### 2.2 Table-based (Fine Dining)
Used for:
- Fine Dining, Rooftop dining, VIP seating

User reserves:
- Slot + guests_count + selected table

Requires extra “table reservation” subsystem (see section 6).

---

## 3) Admin Sidebar: Experience (Menus)

Experience
1. Dashboard
2. Experiences (Full CRUD)
3. Pending Approvals
4. Categories & Tags (Occasions + Curated Days)
5. Slots
6. Add-ons
7. Policies
8. Bookings
9. Tickets (QR)
10. Table Management (if table-based used)
11. Preference Questions
12. Preference Options
13. Preference Answers

---

## 4) Admin → Dashboard (Must Show)

### 4.1 KPI Cards (Top, first view)
1. Today Revenue (paid)
2. Today Paid Bookings
3. 7-day Revenue
4. 7-day Conversion (payment_success/open_details)
5. Active Experiences (published)
6. Pending Approvals

### 4.2 Action Required Panel
- Pending approvals
- High cancellations
- Low ratings
- Capacity alerts (near full)

### 4.3 Charts
- Revenue trend (30d)
- Funnel (7d): view_card → open_details → start_booking → payment_success

### 4.4 Tables
- Top experiences (7d)
- Top vendors (30d)
- Quiz completion (small)

Tables used:
- `experience_bookings`, `experience_user_events`, `experiences`, `experience_slots`, `experience_user_preference_status`

---

## 5) Experiences (Full CRUD)

### 5.1 List Table Columns
- Thumbnail
- Title
- Vendor
- Base price
- Status
- Bookings (30d)
- Revenue (30d)
- Avg rating
- Cancel %
- Actions

### 5.2 Filters
- Search (title/vendor/location)
- Status
- Vendor
- Location
- Occasion / Curated Day tags
- Date range

### 5.3 Create/Edit Required Fields
- vendor_id
- title, description
- price + currency
- location
- media
- status
- **booking_mode**: slot or table
- policy assignment
- add-ons (tab)
- slots (tab)
- tags (occasion/curated day)

### 5.4 Safety Rules
- If experience has paid bookings: cannot delete; only pause/archive.
- booking_mode cannot change after paid bookings exist.

---

## 6) Fine Dining: Table Reservation System

### 6.1 Enable on Experience
Add to `experiences`:
- `booking_mode` ENUM('slot','table') DEFAULT 'slot'

If booking_mode = table:
- user must pick table during booking
- ticket includes table_code

### 6.2 Required Tables (New)
- `experience_venue_tables`
- `experience_slot_table_inventory`
- `experience_table_holds`
- `experience_booking_tables`

### 6.3 User Flow (Table-based)
1. Select slot
2. Select guests_count
3. Select table (filtered by capacity + availability)
4. Create holds (slot + table) for 10 minutes
5. Payment
6. On success:
   - convert holds
   - create booking_tables assignment
   - generate ticket

### 6.4 Rules
- UNIQUE(slot_id, table_id) on booking assignment
- holds expire automatically (scheduler)
- cannot reassign table after ticket used

---

## 7) Booking Engine (Your existing migrations)

### 7.1 Main Tables
- `experience_bookings`
- `experience_booking_addons`
- `experience_payments`
- `experience_tickets`
- `experience_slot_holds`
- `experience_booking_status_logs`

### 7.2 Booking lifecycle
- pending → paid → used
- pending → expired (hold timeout)
- paid → cancelled/refunded (policy rules)

### 7.3 Payment
- `experience_payments.provider_reference` unique
- on callback: update status + booking

### 7.4 Ticket
- 1 ticket per booking
- QR token is unique
- vendor validates → ticket used

---

## 8) Categories vs Vibes vs Types (Final agreed model)

### 8.1 Experience Type (WHAT it is) — NEW
Examples: Spa, Gym, Fine Dining, Brunch, Adventure  
Implementation:
- `experience_types` table
- `experiences.type_id` (required)

### 8.2 Vibes (WHY emotionally) — NEW
Examples: Treat Yourself, Please Them, Challenge Yourself  
Implementation:
- `experience_vibes` table
- pivot `experience_experience_vibes`

### 8.3 Occasions + Curated Days (keep existing)
Use existing:
- `experience_categories` with type = occasion / curated_day
- link via `experience_tags`

> Admin keeps managing occasions and curated days via Categories & Tags menu.

---

## 9) Personalization / Recommendation Engine (Works with your DB)

### 9.1 Tables (Already present)
- `experience_user_events`
- `experience_user_preference_profiles`
- `experience_popularity_daily`
- `experience_user_feed_exposures`

### 9.2 Minimal DB addition (Recommended)
Add:
- `type_code` to `experience_user_events`
- `type_scores_json` to preference profiles

### 9.3 Event weights
- payment_success +50
- save +15
- start_booking +8
- open_details +4
- view_card +1
- skip -2
- cancel_booking -6
- rate: 5★ +30, 4★ +20, 3★ +8, 2★ -10, 1★ -20

### 9.4 Feed mix rule (N items)
- 60% personalized (top scores)
- 30% secondary preferences (diversity)
- 10% explore (trending/new)

### 9.5 Cooldown (use exposures table)
- if skip → cooldown 3 days
- if exposed_count ≥ 3 with no action → cooldown 2 days

### 9.6 Trending
Use `experience_popularity_daily` last 7 days:
- bookings_paid strongest
- saves second
- views weak
- avg_rating boost

---

## 10) Mobile/Web Screens (User Navigation)

### Core flow
Home
 → Experience entry
  → Vibe selection (optional)
   → Feed (cards)
    → Details
     → Select slot
      → Guests count
       → (if table-based) select table
        → Add-ons
         → Pay
          → Ticket/Receipt
           → Validate
            → Rate

### Must log events
- view_card, open_details, save, skip, start_booking, payment_success, rate

---

## 11) Scheduled Jobs (Required)

1. Expire slot holds (`experience_slot_holds`)
2. Expire table holds (`experience_table_holds`) if table-based
3. Update popularity daily (`experience_popularity_daily`)
4. Normalize preference profiles (optional)
5. Clean stale exposures cooldown (optional)

---

## 12) Non-Negotiable Safety Rules

1. Don’t edit paid booking totals.
2. Don’t delete paid tickets/payments.
3. Policy snapshots must remain immutable per booking.
4. Table assignment immutable after used.
5. booking_mode cannot change after paid bookings exist.
6. Webhook must be idempotent.

---

END OF DOCUMENT
