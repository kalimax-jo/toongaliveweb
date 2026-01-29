# TOONGA ADMIN — EXPERIENCE MODULE MENUS (Master Specification)
Version: 1.0  
Scope: Admin Panel → Sidebar → **Experience** (all sub-menus)  
Goal: One reference document that defines **what each menu contains**, **what it manages**, **which tables it uses**, **what relations it depends on**, and **what actions are allowed**.

---

## 0) Experience Module System Map (Relations Summary)

**Core entity:** `experiences` (belongs to `vendors`)  
Everything connects back to `experiences`:

- `experiences` → `experience_slots` (availability/capacity)
- `experiences` → `experience_addons` (upsells)
- `experiences` → `experience_policy` → `cancellation_policies` (rules)
- `experiences` → `experience_bookings` (transactions)
- `experience_bookings` → `experience_booking_addons` (addon snapshot)
- `experience_bookings` → `experience_tickets` (QR)
- `users` → `experience_bookings` (customer)
- `users` → `experience_user_events` (behavior)
- `users` → `experience_user_preference_profiles` (computed preferences)
- `experience_preference_questions` → `experience_preference_options` → `experience_user_preference_answers` (onboarding quiz)
- `experience_user_preference_status` (quiz completion)

**Integrity principles**
- Never hard-delete rows with paid history. Use **soft-delete** or status = archived.
- Slots capacity updates and payment webhooks must be **transactional** and **idempotent**.
- Policies/addon prices must be **snapshotted** into bookings to preserve history.

---

## 1) Sidebar Menu: Experience

### Sub-menus (current)
1. Dashboard
2. Experiences
3. Pending Approvals
4. Categories & Tags
5. Slots
6. Add-ons
7. Policies
8. Bookings
9. Tickets (QR)
10. Preference Questions
11. Preference Options
12. Preference Answers

This document defines each item in detail.

---

# 2) Experience → Dashboard

## Purpose
Operational overview: revenue health, conversion, quality risks, actions needed.

## Must Show (in this exact order)
1. **KPI Cards (6)**
   - Today Revenue (paid)
   - Today Paid Bookings
   - 7-Day Revenue
   - 7-Day Conversion (payment_success / open_details)
   - Active Experiences (published)
   - Pending Approvals
2. **Action Required Panel**
   - Pending approvals list (top 5)
   - High cancellation alerts
   - Low rating alerts
   - Capacity alerts (slots nearly full)
3. **Revenue Trend (30 days)**
4. **Funnel (7 days)**
   - view_card → open_details → start_booking → payment_success
5. **Top Experiences (7 days)**
6. **Top Vendors (30 days)**
7. **Quiz Completion Rate (small box)**

## Tables used
- `experience_bookings`
- `experiences`
- `experience_slots`
- `experience_user_events`
- `experience_user_preference_status`

## Actions available
- Open pending approvals
- View experience detail
- Pause an experience (quick action)
- Open bookings list
- Open policies list

---

# 3) Experience → Experiences (FULL CRUD)

## Purpose
Manage the Experience catalog listings (the root entity).

## List Page (Table) Must Have
- Image (thumbnail)
- Title
- Vendor
- Base Price
- Status
- Bookings (30d)
- Revenue (30d)
- Rating (avg)
- Cancel %
- Actions

## Filters
- Search (title/vendor/location)
- Status (draft/pending/published/paused/rejected/archived)
- Vendor
- Location
- Vibe
- Low rating (<3)
- Date range (created_at)

## Actions per row (dropdown)
- View
- Edit
- Approve (if pending)
- Reject (if pending)
- Pause / Unpause
- Feature / Unfeature (if supported)
- Archive (if has paid bookings)
- Delete (ONLY if no paid bookings)

## Create/Edit Experience Form Must Include
- Vendor select (`vendor_id`)
- Title
- Description
- Base price + currency
- Location (name/address/lat/lng)
- Media (cover + gallery)
- Status (draft/pending/published) *pending/published controlled by role*
- Category assignment (via tags)
  - Vibe (required)
  - Occasion (optional)
  - Curated day (optional)
- Policy assignment

## Experience Detail Page Must Have Tabs
1. General (edit)
2. Slots (manage)
3. Add-ons (manage)
4. Policy (assign)
5. Performance (read-only)
6. Recent Bookings (read-only)

## Tables used
- `experiences`
- `vendors` (existing)
- `experience_tags`
- `experience_categories`
- `experience_slots`
- `experience_addons`
- `experience_policy`
- `cancellation_policies`
- `experience_bookings`
- `experience_user_events`

## Relations
- Experience belongsTo Vendor
- Experience hasMany Slots/Add-ons/Bookings/Tags

---

# 4) Experience → Pending Approvals

## Purpose
Queue of experiences requiring admin decision.

## Must Show
- Experience thumbnail + title
- Vendor
- Submitted date
- Category tags (vibe/occasion/day)
- Policy attached (yes/no)
- Quick actions:
  - Approve
  - Reject (requires reason)
  - View details

## Allowed transitions
- pending_approval → published (approve)
- pending_approval → rejected (reject)

## Tables used
- `experiences`
- `experience_tags` + `experience_categories`
- `experience_policy`

---

# 5) Experience → Categories & Tags

## Purpose
Manage the taxonomy that powers:
- Vibe screen (“What’s the vibe?”)
- Filtering
- Personalization grouping

## Must Support Category Types
- vibe (required)
- occasion
- curated_day

## Must Show
Table:
- Type
- Code
- Label
- Active toggle
- Sort order
- Usage count (optional)

## Actions
- Create category
- Edit category
- Activate/Deactivate
- Reorder (sort_order)

## Rules
- Do not delete categories already used by experiences; allow deactivate instead.

## Tables used
- `experience_categories`
- `experience_tags`
- `experiences` (for usage counts)

---

# 6) Experience → Slots

## Purpose
Admin control of availability per experience.

## Must Show
Two views:
1) **Global Slots List** (filterable)
2) **Slots by Experience** (recommended)

Columns:
- Experience
- Date/Time (start_at/end_at)
- Capacity total
- Capacity booked
- Remaining
- Status (open/closed)
- Price override (if any)
- Actions (edit/toggle)

## Actions
- Create slot (single or bulk)
- Edit slot
- Open/close slot
- Adjust capacity (with safeguards)

## Rules
- Never reduce capacity below already booked.
- Only future slots can be edited freely.

## Tables used
- `experience_slots`
- `experiences`

---

# 7) Experience → Add-ons

## Purpose
Manage upsell items linked to experiences.

## Must Show
- Experience
- Add-on name
- Price
- Active
- Max qty
- Actions

## Actions
- Create add-on
- Edit add-on
- Activate/Deactivate

## Rules
- Past bookings must keep addon snapshot (do not retro-change booking totals)

## Tables used
- `experience_addons`
- `experiences`
- `experience_booking_addons` (read-only reference)

---

# 8) Experience → Policies

## Purpose
Define cancellation/refund/voucher rules.

## Must Show
Table:
- Name
- Cancel before hours
- Refund percent
- Voucher instead (yes/no)
- Voucher validity days
- Active

## Actions
- Create policy
- Edit policy
- Activate/Deactivate

## Assignment
Policy is assigned in Experience Detail or via a bulk tool:
- experiences → experience_policy → cancellation_policies

## Tables used
- `cancellation_policies`
- `experience_policy`
- `experience_bookings` (policy_snapshot_json read-only)

---

# 9) Experience → Bookings

## Purpose
Transaction monitoring and support operations.

## Must Show
Table:
- Booking ref
- Customer
- Experience
- Vendor
- Slot date/time
- Guests
- Total
- Status (pending/paid/cancelled/used/refunded)
- Payment status (if linked)
- Created at
- Actions

## Filters
- Status
- Vendor
- Experience
- Date range
- Payment status
- Cancelled only

## Booking Detail Page Must Show
- Booking summary + items (addons)
- Policy snapshot
- Ticket status + QR reference
- Timeline/status logs (recommended)
- Support actions

## Allowed support actions (role-based)
- Resend ticket (if implemented)
- Mark used (only if ticket validation in-person)
- Cancel booking (only per policy)
- Refund/voucher (only if payment system supports)

## Tables used
- `experience_bookings`
- `experience_booking_addons`
- `experience_slots`
- `users`
- `experiences`
- (payments table if present)

---

# 10) Experience → Tickets (QR)

## Purpose
Ticket monitoring and validation control.

## Must Show
Table:
- Ticket token (masked)
- Booking ref
- Experience
- Vendor
- Status (valid/used/void)
- Validated at
- Actions

## Ticket Detail Must Show
- Booking link
- QR data (render)
- Validation history
- Admin actions (void/reissue) - superadmin only

## Rules
- Used tickets cannot be reverted to valid except by superadmin with audit.

## Tables used
- `experience_tickets`
- `experience_bookings`
- `experiences`

---

# 11) Experience → Preference Questions

## Purpose
Admin controls which onboarding questions appear under “Fill in your profile”.

## Must Show
Table:
- Code
- Title
- Type (single/multi/range/boolean/text)
- Required
- Active
- Sort order

## Actions
- Create question
- Edit question
- Activate/Deactivate
- Reorder

## Tables used
- `experience_preference_questions`

---

# 12) Experience → Preference Options

## Purpose
Manage options for questions (vibes, budgets, occasions, etc).

## Must Show
Table:
- Question
- Code
- Label
- Active
- Sort order
- value_json
- weight (optional)

## Actions
- Create option
- Edit option
- Activate/Deactivate
- Reorder

## Tables used
- `experience_preference_options`
- `experience_preference_questions`

---

# 13) Experience → Preference Answers

## Purpose
Monitor questionnaire adoption and inspect answers (analytics + support).

## Must Show
Two modes:
1) **User completion list**
   - User
   - Completed (yes/no)
   - Completed at
2) **Answers drilldown**
   - User → list questions → selected options / numeric / text

## Metrics at top (small)
- Completion rate
- Top selected vibe
- Top budget band

## Tables used
- `experience_user_preference_answers`
- `experience_user_preference_status`
- `experience_preference_questions`
- `experience_preference_options`
- `users`

---

# 14) Cross-Menu Linking (Required Navigation Relations)

To make admin workflow fast, these links must exist:

- Dashboard → Pending approvals → Experience detail
- Experiences list → Slots tab for selected experience
- Experiences list → Add-ons tab for selected experience
- Experience detail → Bookings for this experience
- Bookings detail → Ticket detail
- Ticket detail → Booking detail
- Categories & Tags → list experiences using this category
- Preference Questions → view options for a question
- Preference Answers → view a user’s preference profile (read-only)

---

# 15) Role Permissions (Minimum)

- **Super Admin**
  - approve/reject, void ticket, refunds, archive/delete
- **Admin**
  - manage experiences, slots, addons, policies, questionnaire
- **Support**
  - bookings view, ticket view, resend ticket, mark used (optional)
- **Marketing**
  - dashboard analytics, categories, questionnaire (no bookings)

(Implement using Gates/Policies or middleware.)

---

# 16) Non-Negotiable Data Rules

1. Do not delete paid bookings.
2. Do not edit booking totals after payment success.
3. Store policy snapshot inside booking.
4. Store addon snapshot inside booking.
5. Update slot capacity with transactions.
6. Payment callbacks must be idempotent.
7. If an experience has paid bookings: only pause/archived allowed.

---

End of Master Specification
