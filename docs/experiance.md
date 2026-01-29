# TOONGA – EXPERIENCE MODULE (Backend DB Documentation)
Version: 1.0  
Scope: Database tables + how they work together + user-event algorithm  
Note: Some tables may already exist in Toonga (Users, Vendors, etc.). Those are listed here for completeness and marked **SKIP IF ALREADY EXISTS**.

---

## 0) Conventions
- IDs: Use the same style as Toonga (UUID or BIGINT). This spec uses `id` generically.
- Money: Use the same storage style as Toonga (recommended: `INT` in minor units or `DECIMAL(12,2)`).
- Time: Store `start_at/end_at` in UTC (or consistent server timezone).
- Status enums: Use ENUM or VARCHAR + CHECK constraints depending on DB choice.

---

# 1) Existing Toonga Tables (SKIP IF ALREADY EXISTS)

## 1.1 users (SKIP IF ALREADY EXISTS)
**Purpose:** Customers.
**Fields (typical):**
- id (PK)
- name
- phone
- email
- created_at
- updated_at

---

## 1.2 vendors (SKIP IF ALREADY EXISTS)
**Purpose:** Partners/merchants who offer experiences.
**Fields (typical):**
- id (PK)
- name
- phone (nullable)
- email (nullable)
- status (active/suspended)
- created_at
- updated_at

---

## 1.3 payments (OPTIONAL: SKIP IF YOU HAVE A UNIVERSAL PAYMENTS TABLE)
If Toonga already has a common `payments` table used across modules, reuse it with:
- `reference_type = 'experience_booking'`
- `reference_id = experience_bookings.id`
Otherwise, create `experience_payments` (see section 4.3).

---

# 2) Experience Catalog (NEW)

## 2.1 experiences (NEW)
**Purpose:** Main Experience listing (package).

**Columns**
- id (PK)
- vendor_id (FK → vendors.id)
- title
- description
- base_price
- currency (default RWF)
- location_name
- address
- lat (nullable)
- lng (nullable)
- cover_media_url
- gallery_media_json (JSON)
- status ENUM('draft','pending_approval','published','paused')
- created_at
- updated_at

**Indexes**
- idx_exp_vendor(vendor_id)
- idx_exp_status(status)
- idx_exp_location(location_name)

---

## 2.2 experience_categories (OPTIONAL NEW)
**Purpose:** Store vibes/occasions/curated days in DB (so you don’t hardcode them).

**Skip if:** You prefer to hardcode vibe/occasion/day in code or store as columns in experiences.

**Columns**
- id (PK)
- type ENUM('vibe','occasion','curated_day')
- code UNIQUE (e.g. treat_yourself, anniversary, savory_sunday)
- label
- active BOOLEAN
- sort_order INT

**Indexes**
- uq_categories_code(code)
- idx_categories_type_active(type, active)

---

## 2.3 experience_tags (OPTIONAL NEW)
**Purpose:** Many-to-many link between experiences and categories.

**Skip if:** You store vibe/occasion/day directly in `experiences` (as JSON or columns).

**Columns**
- experience_id (FK → experiences.id)
- category_id (FK → experience_categories.id)
- created_at

**Primary Key**
- (experience_id, category_id)

**Indexes**
- idx_tags_category(category_id)
- idx_tags_experience(experience_id)

---

## 2.4 experience_slots (NEW)
**Purpose:** Availability + capacity (most important table).

**Columns**
- id (PK)
- experience_id (FK → experiences.id)
- start_at (datetime)
- end_at (datetime)
- capacity_total INT
- capacity_booked INT DEFAULT 0
- price_override (nullable)
- status ENUM('open','closed')
- created_at
- updated_at

**Rules**
- capacity_booked <= capacity_total
- only bookable if status='open' and start_at > now()

**Indexes**
- idx_slots_exp_time(experience_id, start_at)
- idx_slots_status_time(status, start_at)

---

## 2.5 experience_addons (NEW)
**Purpose:** Add-ons/upsells.

**Columns**
- id (PK)
- experience_id (FK → experiences.id)
- name
- description (nullable)
- price
- max_qty (nullable)
- active BOOLEAN DEFAULT true
- created_at
- updated_at

**Indexes**
- idx_addons_exp_active(experience_id, active)

---

# 3) Policies (NEW)

## 3.1 cancellation_policies (NEW)
**Purpose:** Refund/voucher rules.

**Columns**
- id (PK)
- name
- cancel_before_hours INT
- refund_percent INT (0–100)
- voucher_instead BOOLEAN DEFAULT false
- voucher_validity_days INT (nullable)
- notes TEXT (nullable)
- active BOOLEAN DEFAULT true
- created_at
- updated_at

---

## 3.2 experience_policy (NEW)
**Purpose:** Attach policy to an experience.

**Columns**
- experience_id (PK, FK → experiences.id)
- policy_id (FK → cancellation_policies.id)
- created_at

---

# 4) Booking, Payment, Ticketing (NEW)

## 4.1 experience_bookings (NEW)
**Purpose:** Booking record for Experience module.

**Columns**
- id (PK)
- booking_ref UNIQUE (e.g. EXP-202601-000123)
- user_id (FK → users.id)
- vendor_id (FK → vendors.id)
- experience_id (FK → experiences.id)
- slot_id (FK → experience_slots.id)
- guests_count INT
- notes TEXT (nullable)
- subtotal
- addons_total
- fees_total
- total
- status ENUM('pending','paid','cancelled','used','expired','refunded')
- policy_snapshot_json JSON (IMPORTANT)
- created_at
- paid_at (nullable)
- cancelled_at (nullable)
- used_at (nullable)

**Indexes**
- uq_booking_ref(booking_ref)
- idx_booking_user_status(user_id, status)
- idx_booking_vendor_date(vendor_id, created_at)
- idx_booking_slot(slot_id)
- idx_booking_status(status)

**Why policy_snapshot_json?**
Policy may change later; existing bookings must keep original rules.

---

## 4.2 experience_booking_addons (NEW)
**Purpose:** Store selected add-ons with price snapshot.

**Columns**
- id (PK)
- booking_id (FK → experience_bookings.id)
- addon_id (FK → experience_addons.id)
- qty INT
- unit_price
- line_total

**Indexes**
- idx_ba_booking(booking_id)

---

## 4.3 experience_payments (OPTIONAL NEW)
**Purpose:** Payment tracking for experience bookings.

**Skip if:** You reuse Toonga’s existing `payments` table.

**Columns**
- id (PK)
- booking_id (FK → experience_bookings.id)
- provider ENUM('momo','card','wallet')
- provider_reference UNIQUE
- amount
- currency
- status ENUM('initiated','success','failed','reversed')
- callback_payload_json JSON (nullable)
- created_at
- updated_at

**Indexes**
- uq_provider_reference(provider_reference)
- idx_pay_booking(booking_id)
- idx_pay_status(status)

**Critical rule**
Webhook must be idempotent:
- If already success → ignore duplicates.

---

## 4.4 experience_tickets (NEW)
**Purpose:** QR ticket (entry validation).

**Columns**
- id (PK)
- booking_id UNIQUE (FK → experience_bookings.id)
- qr_token UNIQUE
- status ENUM('valid','used','void')
- validated_by_vendor_user_id (nullable)
- validated_at (nullable)
- created_at
- updated_at

**Indexes**
- uq_ticket_booking(booking_id)
- uq_ticket_token(qr_token)
- idx_ticket_status(status)

**Security**
- qr_token should be signed (HMAC/JWT) and verified server-side.

---

## 4.5 experience_slot_holds (RECOMMENDED NEW)
**Purpose:** Prevent overbooking while payment pending (reserve capacity 10–15 mins).

**Columns**
- id (PK)
- slot_id (FK → experience_slots.id)
- booking_id (FK → experience_bookings.id)
- qty INT
- expires_at datetime
- status ENUM('active','released','converted')
- created_at

**Indexes**
- idx_hold_slot_status(slot_id, status)
- idx_hold_expires(expires_at)

**Flow**
- booking created → hold active (expires in 15 minutes)
- payment success → hold converted, increase capacity_booked
- timeout/payment failed → hold released

---

## 4.6 experience_booking_status_logs (OPTIONAL RECOMMENDED)
**Purpose:** Audit/debug disputes.

**Columns**
- id (PK)
- booking_id (FK → experience_bookings.id)
- old_status
- new_status
- reason TEXT (nullable)
- meta_json JSON (nullable)
- created_at

---

# 5) User Events + Personalization (NEW)

## 5.1 experience_user_events (NEW)
**Purpose:** Track user actions to learn preferences.

**Columns**
- id (PK)
- user_id (FK → users.id)
- event_type ENUM(
  'view_card','open_details','save','skip','share',
  'start_booking','payment_success','cancel_booking','rate'
)
- experience_id (FK → experiences.id)
- vendor_id (nullable, FK → vendors.id)
- vibe_code (nullable)
- occasion_code (nullable)
- curated_day_code (nullable)
- location_name (nullable)
- price_band (nullable)
- rating_value (nullable, 1–5)
- created_at

**Indexes**
- idx_events_user_time(user_id, created_at)
- idx_events_user_type(user_id, event_type)
- idx_events_exp(experience_id)

---

## 5.2 experience_user_preference_profiles (NEW)
**Purpose:** Cached scores for fast feed ranking.

**Columns**
- user_id (PK, FK → users.id)
- vibe_scores_json JSON
- occasion_scores_json JSON
- curated_day_scores_json JSON
- vendor_scores_json JSON
- location_scores_json JSON
- price_band_scores_json JSON
- last_recalculated_at datetime
- updated_at

---

## 5.3 experience_popularity_daily (OPTIONAL NEW)
**Purpose:** Trending boost (7-day trend).

**Skip if:** You don’t need trending in MVP.

**Columns**
- date (DATE)
- experience_id (FK → experiences.id)
- views INT
- saves INT
- bookings_paid INT
- avg_rating DECIMAL(3,2) (nullable)
- updated_at

**Primary Key**
- (date, experience_id)

---

## 5.4 experience_user_feed_exposures (OPTIONAL NEW)
**Purpose:** Prevent repeating the same card too much.

**Columns**
- id (PK)
- user_id (FK → users.id)
- experience_id (FK → experiences.id)
- exposed_count INT DEFAULT 1
- last_exposed_at datetime
- last_action ENUM('none','skip','save','open_details') DEFAULT 'none'
- cooldown_until datetime (nullable)

**Indexes**
- uq_exposure_user_exp(user_id, experience_id)
- idx_exposure_user_time(user_id, last_exposed_at)

---

# 6) Core Flows (How tables work)

## 6.1 Publish Experience
1) Vendor creates row in `experiences` (draft)  
2) Create slots in `experience_slots`  
3) Add upsells in `experience_addons`  
4) Attach policy in `experience_policy`  
5) Admin approves → `experiences.status = published`  

---

## 6.2 Booking Flow (Safe with Holds)
1) Customer selects `slot_id` + add-ons  
2) Create `experience_bookings` status='pending' + `experience_booking_addons`  
3) Create `experience_slot_holds` status='active' (expires +15min)  
4) Initiate payment (reuse Toonga payments OR `experience_payments`)  
5) On payment success webhook:
   - Mark payment success (idempotent)
   - Update booking → status='paid', paid_at=now
   - Convert hold → status='converted'
   - Increase `experience_slots.capacity_booked += guests_count`
   - Create `experience_tickets` with qr_token status='valid'
   - Log `experience_user_events(payment_success)`

---

## 6.3 Ticket Scan (Vendor)
Vendor scans QR:
1) Find ticket by `qr_token`  
2) Validate:
   - ticket.status='valid'
   - booking.status='paid'
3) Mark:
   - ticket.status='used'
   - booking.status='used', used_at=now

---

## 6.4 Cancellation Flow
1) Load booking `policy_snapshot_json`  
2) Check `slot.start_at - now` >= cancel_before_hours  
3) If allowed:
   - booking.status='cancelled'
   - ticket.status='void'
   - refund/voucher logic per snapshot
   - if capacity already booked: reduce booked capacity (and ensure not negative)

---

# 7) Personalization Algorithm (Events → Feed)

## 7.1 Event weights (tuneable)
Suggested points:
- view_card: +0.2
- open_details: +2
- save: +5
- share: +4
- start_booking: +7
- payment_success: +15
- skip: -2
- cancel_booking: -5
- rate:
  - 5★: +10
  - 4★: +6
  - 3★: +1
  - 2★: -6
  - 1★: -10

## 7.2 Updating preference profile
On each event:
1) Insert into `experience_user_events`
2) Update `experience_user_preference_profiles` JSON scores:
   - vibe_scores[vibe_code] += points
   - vendor_scores[vendor_id] += points
   - occasion_scores[occasion_code] += points (if exists)
   - location_scores[location_name] += points
   - price_band_scores[price_band] += points

### Time decay (recommended)
Weekly job:
- Multiply all scores by 0.90 (older behavior matters less)

## 7.3 Building the feed (ranking)
Candidate pool:
- experiences.status='published'
- has future open slots
- exclude items in cooldown (optional exposures table)

Score formula (simple and effective):
score =
- 0.35 * vibe_match
- 0.15 * occasion_match
- 0.15 * vendor_affinity
- 0.10 * location_affinity
- 0.10 * price_fit
- 0.10 * trending_boost (optional)
- 0.05 * quality_boost

Exploration mix:
- 70% top personalized
- 20% trending near user
- 10% new/random (to keep discovery)

Skip/cooldown rule (optional):
- if user skipped same experience 3 times → hide for 14 days

---

# 8) What you add vs what you reuse

## Reuse from Toonga (usually)
- users
- vendors
- payments (if universal)
- authentication/roles

## Add new (Experience module)
- experiences
- experience_slots
- experience_addons
- cancellation_policies
- experience_policy
- experience_bookings
- experience_booking_addons
- experience_tickets
- experience_slot_holds (recommended)
- experience_user_events
- experience_user_preference_profiles
- (optional) experience_popularity_daily
- (optional) experience_user_feed_exposures
- (optional) experience_categories + experience_tags

---

End of Document
