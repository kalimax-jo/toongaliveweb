# TOONGA EXPERIENCE — TABLE-BASED vs SLOT-BASED BOOKING (System Working Spec)
Version: 1.0  
Goal: Add Fine Dining “Table Choice” without breaking current Experience design and booking engine.

---

## 1) Purpose

We already have a working booking engine:
- Experiences
- Slots (availability + capacity)
- Slot holds (qty + expires_at)
- Bookings + payments + tickets

We now add **Table Reservation** as an OPTIONAL feature used only by some experiences (e.g., Fine Dining).

This spec defines:
- How admin marks an experience as table-based
- How backend behaves for both modes
- What tables are required
- Booking flow rules to avoid conflicts

---

## 2) Two Booking Modes (Non-negotiable)

### A) SLOT-BASED (Default)
Used for:
- Spa sessions, Gym classes, Events, Activities

Booking reserves:
- Slot
- Guest count (qty)

Capacity control:
- `experience_slot_holds` + `experience_slots.capacity_*`

Tables are NOT involved.

---

### B) TABLE-BASED (Fine Dining / Lounge)
Used for:
- Fine Dining, Rooftop dining, VIP seating

Booking reserves:
- Slot
- Guest count
- Specific table (table_id)

Capacity control:
- Slot hold (qty) still used (optional but recommended)
- Table hold + final table assignment ensures **no double booking**

---

## 3) Admin: Creating an Experience (Key Rule)

When admin creates or edits an experience, admin must select:

### Field: booking_mode
Values:
- `slot` (default)
- `table` (fine dining)

**Meaning**
- `slot`: user selects slot + guests, no table screen
- `table`: user must select slot + guests + table

> This field must be visible in the Experience Create/Edit form.

---

## 4) Database Requirements

### 4.1 Add booking_mode to experiences
Add one column:

- `experiences.booking_mode` ENUM('slot','table') DEFAULT 'slot'

OR use:
- `experiences.is_table_based` BOOLEAN DEFAULT false

Recommended: ENUM (clear and future-proof).

---

### 4.2 Keep existing booking tables (Already exists)
✅ Current tables remain unchanged:
- `experience_bookings` (already has `guests_count`, `slot_id`)
- `experience_payments`
- `experience_tickets`
- `experience_slot_holds`

---

### 4.3 Add Table Reservation Tables (New)

#### A) Tables inventory (physical tables)
`experience_venue_tables`
- vendor_id
- optional venue_id
- table_code (T1, VIP-3)
- min_capacity / max_capacity
- zone (VIP, Outdoor, Window)
- is_active

#### B) Slot availability mapping
`experience_slot_table_inventory`
- slot_id
- table_id
- is_available (true/false)
- UNIQUE(slot_id, table_id)

#### C) Table holds (lock during payment)
`experience_table_holds`
- slot_id
- table_id
- user_id
- booking_id (nullable)
- status (held/released/converted/expired)
- expires_at

#### D) Final assignment
`experience_booking_tables`
- booking_id
- slot_id
- table_id
- guests_count (optional)
- assigned_by (user/admin/vendor)
- UNIQUE(slot_id, table_id)  ✅ prevents double booking

---

## 5) Customer Booking Flow (Exact Behavior)

### 5.1 Shared Steps (Both modes)
1. User selects experience
2. User selects slot (`slot_id`)
3. User enters guests count (`guests_count`)
4. Backend creates a **booking** (status = pending)
5. Backend creates **slot hold** in `experience_slot_holds`
   - qty = guests_count
   - expires_at = now + 10 minutes

---

### 5.2 SLOT-BASED mode (booking_mode = slot)
After step 5:
6. User pays
7. Payment success webhook:
   - mark booking paid
   - convert slot hold → converted
   - increment slot capacity_booked
   - generate ticket (qr_token)
8. Ticket validated at vendor → booking used

✅ No table selection is shown in UI.

---

### 5.3 TABLE-BASED mode (booking_mode = table)
After step 3 (guests count):
4. Backend returns available tables list for chosen slot:
   Show only tables that satisfy:
   - table.max_capacity >= guests_count
   - inventory record exists for slot AND is_available = true
   - table not assigned already in `experience_booking_tables` for this slot
   - no active hold exists in `experience_table_holds` (status=held, expires_at > now)

5. User selects a table (`table_id`)
6. Backend creates **table hold** in `experience_table_holds`
   - expires_at = now + 10 minutes
   - status = held
   - link to user_id

7. User pays
8. Payment success webhook (DB transaction):
   - mark booking paid
   - convert slot hold → converted
   - convert table hold → converted
   - create `experience_booking_tables` row (booking_id, slot_id, table_id)
   - generate ticket
   - ticket/receipt must display table_code

✅ Table selection is mandatory for this mode.

---

## 6) Holds Expiry Rules (Prevents Ghost Reservations)

### 6.1 Slot holds
- If expires_at < now and status=active → status=released

### 6.2 Table holds
- If expires_at < now and status=held → status=expired

Scheduler job must run every minute or every 5 minutes.

---

## 7) Cancellation Rules

If booking cancelled (future slot):
- status → cancelled
- release table assignment (if exists)
- apply policy snapshot rules for refund/voucher
- slots capacity logic must reflect cancellation (depends on your current rules)

---

## 8) Ticket Rules (Table-Based)

When experience.booking_mode = table:
Ticket view must include:
- table_code
- guests_count
- slot time

QR scan screen must show:
- Booking ref
- Table code
- Guests count
- Slot time

---

## 9) Admin Experience Edit Rules (Safety)

### 9.1 Changing booking_mode
- Allowed only if NO paid bookings exist for this experience.
- If paid bookings exist:
  - booking_mode becomes locked (read-only)
  - only allow pause/archived

Reason: prevents breaking historical data.

---

## 10) UI Contract (So design stays consistent)

- For most experiences: Booking = Slot + Guests → Pay
- For Fine Dining: Booking = Slot + Guests + Table → Pay
- “Table choice” component appears ONLY when `booking_mode = table`

This keeps your current design intact and prevents mixing flows.

---

END OF DOCUMENT
