# TOONGA EXPERIENCE MODULE
# TABLE RESERVATION SYSTEM — ADMIN & FUNCTIONAL SPECIFICATION
Version: 1.0
Scope: Experience → Table Reservation
Status: Architecture Ready for Development

---

# 1. PURPOSE

The Table Reservation System enables users to:

- Select a specific table during booking
- Prevent double booking through locking
- Attach tables to a booking
- Track seating usage
- Support premium/VIP table pricing

This document defines:

- Admin menus required
- Functional flows
- Data relationships
- UI requirements
- Validation rules
- Operational rules

---

# 2. SIDEBAR ADDITIONS

Under Experience menu add:

Experience
  - Dashboard
  - Experiences
  - Pending Approvals
  - Categories & Tags
  - Slots
  - Add-ons
  - Policies
  - Bookings
  - Tickets (QR)
  - **Table Management**
      - Venues
      - Tables
      - Slot Inventory
      - Table Holds
      - Booking Tables
  - Preference Questions
  - Preference Options
  - Preference Answers

---

# 3. DOMAIN STRUCTURE

The Table Reservation System consists of:

1. Venue Layer
2. Table Inventory Layer
3. Slot Availability Layer
4. Hold Layer (temporary locks)
5. Booking Assignment Layer

---

# 4. ADMIN MENU SPECIFICATION

---

## 4.1 Experience → Table Management → Venues

### Purpose
Manage restaurant/hotel physical locations.

### Page Must Contain
- Venue Name
- Vendor
- Address
- City
- Coordinates (optional)
- Active toggle
- Edit/Delete (soft delete only)

### Rules
- Cannot delete venue if tables exist.
- Use deactivate instead.

### Tables Used
- experience_venues
- vendors

---

## 4.2 Experience → Table Management → Tables

### Purpose
Define physical seating units.

### Table Columns
- Table Code (T1, VIP-3)
- Name (Window table)
- Zone (VIP, Outdoor, Main Hall)
- Min Capacity
- Max Capacity
- Active toggle
- Vendor
- Venue (optional)

### Required Validations
- table_code must be unique per vendor
- max_capacity ≥ min_capacity
- Cannot delete if linked to booking
- Use deactivate instead

### Tables Used
- experience_venue_tables

---

## 4.3 Experience → Table Management → Slot Inventory

### Purpose
Define which tables are available for a specific slot.

### UI Modes

Mode A: Filter by Experience → Slot
Mode B: Global list (filterable)

### Columns
- Experience
- Slot (date/time)
- Table
- Available (toggle)
- Capacity info

### Rules
- When slot is created:
  Optionally auto-copy all active tables
- If table deactivated:
  Remove from future slots only

### Tables Used
- experience_slots
- experience_slot_table_inventory
- experience_venue_tables

---

## 4.4 Experience → Table Management → Table Holds

### Purpose
Monitor temporary locks during payment.

### Columns
- Slot
- Table
- User
- Booking (if created)
- Status (held/expired/converted/released)
- Expires At
- Created At

### Actions
- Manually release hold (admin only)
- View linked booking

### Rules
- Expired holds auto-cleaned by scheduler
- Only active holds affect availability

### Tables Used
- experience_table_holds

---

## 4.5 Experience → Table Management → Booking Tables

### Purpose
View final table assignments.

### Columns
- Booking Ref
- Experience
- Slot
- Table Code
- Guests Count
- Assigned By
- Status (paid/used/cancelled)

### Actions
- View booking
- Reassign table (admin only, before use)
- Void table assignment (super admin only)

### Rules
- Cannot assign table twice for same slot
- Cannot change table after ticket used

### Tables Used
- experience_booking_tables
- experience_bookings
- experience_venue_tables

---

# 5. USER FLOW (WITH TABLE SELECTION)

---

## Step 1: User selects Experience
System returns:
- Available slots

---

## Step 2: User selects Slot
System returns:
- Available tables filtered by:
  - slot_id
  - capacity >= guest_count
  - no active hold
  - not already booked

---

## Step 3: User selects Table
System:
- Creates record in experience_table_holds
- expires_at = now + 10 minutes
- status = held

---

## Step 4: Payment Initiated
Booking created as pending

---

## Step 5: Payment Success
System must:

1. Convert hold to converted
2. Insert into experience_booking_tables
3. Generate ticket
4. Update booking status = paid

All inside DB transaction.

---

## Step 6: If Payment Fails or Timeout
- Mark hold expired
- Release table

---

# 6. VALIDATION RULES

1. A table cannot be double-booked for same slot.
2. A hold cannot overlap with another active hold.
3. Capacity rules must be respected.
4. Guests count must fit table max capacity.
5. Changing slot invalidates table selection.
6. Admin cannot reduce capacity below already assigned tables.

---

# 7. INDEXING REQUIREMENTS (PERFORMANCE)

Must index:

- experience_table_holds (slot_id, expires_at)
- experience_table_holds (table_id, status)
- experience_booking_tables (slot_id, table_id)
- experience_slot_table_inventory (slot_id, table_id)

Without indexes, availability queries will slow down.

---

# 8. SECURITY RULES

- Only admin can manually override table assignment.
- Only super admin can void used booking table.
- All reassignment must be logged (audit trail recommended).

---

# 9. OPTIONAL FEATURES (PHASE 2)

- Visual seat map layout (drag-drop)
- VIP table price multiplier
- Table-specific add-ons
- Auto-assign best table based on user preference
- Table-specific cancellation rules

---

# 10. SYSTEM RELATIONSHIP SUMMARY

Vendor
   ↓
Venue
   ↓
Venue Tables
   ↓
Slot Inventory
   ↓
Table Hold
   ↓
Booking
   ↓
Booking Table Assignment
   ↓
Ticket

This integrates fully with:
- Experience
- Slots
- Bookings
- Payments
- Personalization

---

# 11. NON-NEGOTIABLE RULES

1. Never delete tables with historical booking data.
2. Never edit booking table assignments after ticket used.
3. Always use DB transactions for hold → booking conversion.
4. Always enforce UNIQUE(slot_id, table_id) at DB level.
5. Expired holds must be cleaned automatically.

---

END OF DOCUMENT
