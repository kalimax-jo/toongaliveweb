````md
# TOONGA – EXPERIENCE PREFERENCES (Fill in your profile)
## Backend DB Documentation (PostgreSQL)
Version: 1.0  
Goal: Store a dynamic preference questionnaire that customizes the Experience feed.

This module supports:
- Adding/editing questions without app code changes
- Single-choice, multi-choice, range, boolean, and text questions
- Storing user answers
- Converting answers into the recommendation profile (`experience_user_preference_profiles`)

> NOTE: If you already created `experience_user_preference_profiles`, keep using it as the **scoring cache**.  
> These new tables store the **raw questionnaire configuration + user answers**.

---

# 1) Tables Overview

## NEW TABLES
1. `experience_preference_questions`
2. `experience_preference_options`
3. `experience_user_preference_answers`

## EXISTING (REUSED)
- `users` (SKIP if already exists)
- `experience_user_preference_profiles` (recommended, scoring cache)

---

# 2) Table: experience_preference_questions

### Purpose
Defines preference questions shown in “Fill in your profile”.

### PostgreSQL Structure

```sql
CREATE TABLE experience_preference_questions (
  id BIGSERIAL PRIMARY KEY,

  code VARCHAR(100) UNIQUE NOT NULL,          -- e.g. 'vibe', 'budget', 'occasion'
  title VARCHAR(255) NOT NULL,                -- e.g. "What’s the vibe?"
  description TEXT NULL,

  question_type VARCHAR(30) NOT NULL,         -- 'single_choice' | 'multi_choice' | 'range' | 'boolean' | 'text'
  is_required BOOLEAN NOT NULL DEFAULT false,
  active BOOLEAN NOT NULL DEFAULT true,
  sort_order INT NOT NULL DEFAULT 0,

  -- Optional behavior
  min_value NUMERIC NULL,                     -- for range questions (optional)
  max_value NUMERIC NULL,                     -- for range questions (optional)
  step_value NUMERIC NULL,                    -- for range questions (optional)
  ui_hint VARCHAR(50) NULL,                   -- e.g. 'chips', 'slider', 'radio'

  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
````

### Indexes

```sql
CREATE INDEX idx_exp_pref_q_active_sort
ON experience_preference_questions(active, sort_order);
```

### Example records

* code=`vibe`, type=`single_choice` (or `multi_choice`)
* code=`occasion`, type=`multi_choice`
* code=`budget`, type=`single_choice`
* code=`location`, type=`single_choice`
* code=`weekdays_or_weekend`, type=`single_choice`

---

# 3) Table: experience_preference_options

### Purpose

Defines options for questions (e.g., vibes list, budgets, occasions).

### PostgreSQL Structure

```sql
CREATE TABLE experience_preference_options (
  id BIGSERIAL PRIMARY KEY,

  question_id BIGINT NOT NULL
    REFERENCES experience_preference_questions(id)
    ON DELETE CASCADE,

  code VARCHAR(100) NOT NULL,                 -- e.g. 'treat_yourself', '50_100k'
  label VARCHAR(255) NOT NULL,                -- display label
  active BOOLEAN NOT NULL DEFAULT true,
  sort_order INT NOT NULL DEFAULT 0,

  -- Optional metadata (helps algorithm/UI)
  value_json JSONB NOT NULL DEFAULT '{}'::jsonb,  -- e.g. {"min":50000,"max":100000}
  weight NUMERIC NULL,                            -- optional score boost weight

  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT uq_exp_pref_opt UNIQUE (question_id, code)
);
```

### Indexes

```sql
CREATE INDEX idx_exp_pref_opt_question_active_sort
ON experience_preference_options(question_id, active, sort_order);
```

### Notes

* For budget options, store min/max in `value_json`
* For location options, store city/district codes
* For vibe options, `code` should match your existing vibe taxonomy (`treat_yourself`, etc.)

---

# 4) Table: experience_user_preference_answers

### Purpose

Stores what each user answered in the questionnaire.

### PostgreSQL Structure

```sql
CREATE TABLE experience_user_preference_answers (
  id BIGSERIAL PRIMARY KEY,

  user_id BIGINT NOT NULL
    REFERENCES users(id)
    ON DELETE CASCADE,

  question_id BIGINT NOT NULL
    REFERENCES experience_preference_questions(id)
    ON DELETE CASCADE,

  option_id BIGINT NULL
    REFERENCES experience_preference_options(id)
    ON DELETE SET NULL,

  -- for free-form answers
  free_text TEXT NULL,

  -- for range/number answers
  numeric_value NUMERIC NULL,

  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  -- Allow multi-select by permitting multiple rows for same question with different option_id
  -- But prevent duplicates:
  CONSTRAINT uq_exp_user_answer UNIQUE (user_id, question_id, option_id)
);
```

### Indexes

```sql
CREATE INDEX idx_exp_user_answers_user
ON experience_user_preference_answers(user_id);

CREATE INDEX idx_exp_user_answers_question
ON experience_user_preference_answers(question_id);
```

### How to represent question types

* **single_choice**: 1 row per user/question (one option_id)
* **multi_choice**: multiple rows per user/question (many option_id)
* **range**: store numeric_value, option_id can be NULL
* **boolean**: either use options (yes/no) or store numeric_value (1/0)
* **text**: store free_text

---

# 5) How this connects to personalization

## 5.1 Onboarding flow

1. App requests questions:

   * `GET /experience/preferences/questions`
2. User submits answers:

   * `POST /experience/preferences/answers`
3. Backend:

   * upserts into `experience_user_preference_answers`
   * converts answers to initial score boosts in `experience_user_preference_profiles`
   * marks “profile completed” (see section 6)

## 5.2 Converting answers to scores

Example mapping:

* If user selects vibe `treat_yourself`:

  * profile.vibe_scores['treat_yourself'] += 10
* If user selects budget `50_100k`:

  * profile.price_band_scores['50_100k'] += 10
* If user selects occasion `anniversary`:

  * profile.occasion_scores['anniversary'] += 10

> Behavior events (save/booking/rating) will later override and refine these scores.

---

# 6) Optional: Track completion status (Recommended)

If you don’t already track this in users table, add a small table:

```sql
CREATE TABLE experience_user_preference_status (
  user_id BIGINT PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
  is_completed BOOLEAN NOT NULL DEFAULT false,
  completed_at TIMESTAMP NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
```

This controls when to show the “Fill in your profile” button.

---

# 7) Minimal MVP Setup (Recommended questions)

Start with only 5–7 questions (fast onboarding):

1. vibe (single or multi)
2. budget (single)
3. location (single)
4. occasions (multi)
5. preferred days (weekend/weekday)
6. “with who” (solo/couple/friends/family) (optional)

---

End of document

```
```
