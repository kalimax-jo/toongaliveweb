# TOONGA EXPERIENCE MODULE
# TAXONOMY STRUCTURE UPDATE (Experience Types + Vibes)
Version: 1.0
Status: Structural Adjustment
Purpose: Separate Functional Categories from Emotional Vibes

---

# 1. OVERVIEW

The Experience module must support layered classification.

We now formally separate:

1. Experience Type (Functional)
2. Vibe (Emotional)
3. Occasion (Contextual)
4. Curated Day (Marketing)

Each is an independent classification dimension.

This document defines new tables and adjustments.

---

# 2. CLASSIFICATION LAYERS

## 2.1 Experience Type (WHAT it is)

Defines the functional service.

Examples:
- Spa
- Gym
- Fine Dining
- Rooftop Lounge
- Brunch
- Adventure
- Workshop
- Live Music
- Retreat

Each experience MUST have exactly one primary Experience Type.

---

## 2.2 Vibe (WHY emotionally)

Defines emotional intention.

Examples:
- Treat Yourself
- Please Them
- Challenge Yourself
- Relax & Recharge
- Celebrate Big
- Explore & Discover

One experience may have multiple Vibes.

---

## 2.3 Occasion (WHEN / FOR WHAT)

Examples:
- Birthday
- Anniversary
- Team Building
- Date Night
- Corporate Event

Optional. Multiple allowed.

---

## 2.4 Curated Day (Marketing Campaign Layer)

Examples:
- Mindset Monday
- Wellness Wednesday
- Savory Sunday

Optional. Time-bound.

---

# 3. DATABASE STRUCTURE

## 3.1 experience_types (NEW TABLE)

CREATE TABLE experience_types (
  id BIGSERIAL PRIMARY KEY,
  code VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL,
  description TEXT NULL,
  icon VARCHAR(255) NULL,
  sort_order INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

Relationship:
experiences.type_id REFERENCES experience_types(id)

Each experience must have one type_id.

---

## 3.2 experience_vibes (NEW TABLE)

CREATE TABLE experience_vibes (
  id BIGSERIAL PRIMARY KEY,
  code VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL,
  description TEXT NULL,
  icon VARCHAR(255) NULL,
  cover_image VARCHAR(255) NULL,
  sort_order INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

---

## 3.3 experience_experience_vibes (PIVOT TABLE)

CREATE TABLE experience_experience_vibes (
  id BIGSERIAL PRIMARY KEY,
  experience_id BIGINT NOT NULL REFERENCES experiences(id) ON DELETE CASCADE,
  vibe_id BIGINT NOT NULL REFERENCES experience_vibes(id) ON DELETE CASCADE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_experience_vibe UNIQUE (experience_id, vibe_id)
);

This creates many-to-many relation:
Experience ↔ Vibe

---

## 3.4 Occasions (Optional Dedicated Table)

If separating from categories:

CREATE TABLE experience_occasions (
  id BIGSERIAL PRIMARY KEY,
  code VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL,
  sort_order INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

Pivot:
experience_experience_occasions

---

## 3.5 Curated Days (Optional Dedicated Table)

CREATE TABLE experience_curated_days (
  id BIGSERIAL PRIMARY KEY,
  code VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL,
  subtitle TEXT NULL,
  cover_image VARCHAR(255) NULL,
  active_from DATE NULL,
  active_to DATE NULL,
  sort_order INT DEFAULT 0,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

Pivot:
experience_experience_curated_days

---

# 4. UPDATED EXPERIENCE TABLE

Modify experiences table:

ALTER TABLE experiences
ADD COLUMN type_id BIGINT REFERENCES experience_types(id);

Constraint:
type_id NOT NULL

---

# 5. ADMIN PANEL ADJUSTMENTS

Under Experience menu add:

- Experience Types
- Vibes
- Occasions (if separated)
- Curated Days (if separated)

---

## 5.1 Experience Types Menu

CRUD:
- Create type
- Edit
- Activate/Deactivate
- Reorder

Used in:
Experience Create/Edit form (required dropdown)

---

## 5.2 Vibes Menu

CRUD:
- Create vibe
- Edit
- Upload icon/cover
- Activate/Deactivate
- Reorder

Used in:
- “What’s the vibe?” screen
- Personalization engine
- Experience filtering
- Analytics

---

# 6. USER FLOW WITH NEW STRUCTURE

User opens Experience →
Sees Vibes →
Selects Vibe →
System returns experiences where:

experience_experience_vibes.vibe_id = selected

Inside results:
Each experience shows its type (Spa, Gym, Dining)

Optional filter by Type.

---

# 7. PERSONALIZATION UPDATE

In experience_user_preference_profiles:

Add structure:

{
  "vibe_scores": {},
  "type_scores": {},
  "occasion_scores": {}
}

When user:
- Books Spa → increase type_score["spa"]
- Selects Treat Yourself → increase vibe_score["treat_yourself"]

Ranking logic becomes multi-layered.

---

# 8. FINAL RELATIONSHIP MODEL

Experience
  → type (1)
  → vibes (many)
  → occasions (many)
  → curated days (many)
  → slots (many)
  → addons (many)
  → bookings (many)

This structure ensures:

- Emotional filtering
- Functional classification
- Contextual grouping
- Marketing campaigns
- Personalization scoring

All independent but connected.

---

END OF DOCUMENT
