Good. Now we design **Experience → Experiences** page properly.

This page is not analytics.

This is the **control center for all experience listings**.

No fluff. Only what must be there.

---

# ✅ EXPERIENCE → EXPERIENCES (Main Management Page)

This page must allow admin to:

* View all experiences
* Approve / Reject
* Edit
* Pause / Unpause
* Feature
* Monitor performance quickly

---

# 1️⃣ Top Controls (Header Section)

At the top:

### 🔹 Search Bar

Search by:

* Experience title
* Vendor name
* Location

### 🔹 Filters

Dropdown filters:

* Status

  * Draft
  * Pending Approval
  * Published
  * Paused
* Vendor
* Location
* Vibe
* Date created
* Low rating (<3⭐)

### 🔹 “Create Experience” Button (if admin allowed)

---

# 2️⃣ Experience Table (Core Section)

Columns must be:

### 1. Image (thumbnail)

Small square preview.

### 2. Title

Clickable → opens detail page.

### 3. Vendor

### 4. Base Price

### 5. Status

Badge:

* 🟡 Pending
* 🟢 Published
* 🔴 Paused
* ⚪ Draft

### 6. Bookings (Last 30 days)

### 7. Revenue (Last 30 days)

### 8. Rating (Avg ⭐)

### 9. Cancellation %

### 10. Actions

Actions dropdown:

* View
* Edit
* Approve (if pending)
* Reject (if pending)
* Pause
* Unpause
* Feature / Unfeature
* Delete (if draft only)

---

# 3️⃣ Row Quick Indicators (Visual Cues)

Add small alert indicators:

* 🔥 Trending (high bookings 7d)
* ⚠️ High cancellation rate
* ⭐ Low rating
* 🟢 Almost sold out (if future slots >80% booked)

This allows admin to scan without opening.

---

# 4️⃣ Experience Detail Page (When Clicked)

When admin clicks an experience, must show:

---

## A. Basic Info

* Title
* Vendor
* Description
* Images
* Location
* Categories (Vibe / Occasion / Curated Day)
* Policy assigned

Buttons:

* Edit
* Pause / Publish
* Feature

---

## B. Performance Snapshot

* Total revenue (lifetime)
* Paid bookings (lifetime)
* 7-day bookings
* Avg rating
* Cancellation rate

---

## C. Slots Overview

List:

* Date
* Capacity
* Booked
* Remaining
* Status (open/closed)

Quick toggle open/close.

---

## D. Add-ons

List:

* Name
* Price
* Active toggle

---

## E. Recent Bookings (Last 10)

Quick preview with link to booking.

---

# 5️⃣ Approval Workflow

If experience status = pending_approval:

Admin must see:

* Approve button (green)
* Reject button (red)
* Optional comment field

On approve:
status → published

On reject:
status → rejected + store reason

---

# 6️⃣ Feature Control

Add boolean field:
`is_featured`

Admin can toggle.

Featured experiences appear:

* On home banner
* On curated section
* On “Top Picks”

---

# 7️⃣ Permissions

Super Admin:

* Delete
* Reject
* Feature

Admin:

* Approve
* Pause

Support:

* View only

---

# 8️⃣ What This Page Is NOT

Not:

* Booking management
* Policy editing
* Questionnaire editing

Keep it clean.

---

# Final Structure Summary

Experience → Experiences page must have:

1. Search + filters
2. Table with performance columns
3. Quick action buttons
4. Row indicators
5. Detail page with:

   * Info
   * Performance
   * Slots
   * Add-ons
   * Recent bookings


