Below is a **full, practical dev documentation** to add **“Experience”** into your **Laravel Admin sidebar (below Products)** with an **expandable dropdown** and working routes/pages. I’ll write it assuming your admin is a **custom Laravel Blade dashboard** (like your screenshot).

You can copy this into a file like: `docs/admin-experience-menu.md`

````md
# Toonga Admin – Add “Experience” Menu (Expandable) Under Products
Version: 1.0  
Stack: Laravel (custom admin dashboard) + Postgres  
Goal: Add a sidebar parent item “Experience” below Products, expandable with sub-menus and routes.

---

## 1) Target Sidebar Structure

Place **Experience** directly below **Products**:

- Products
- **Experience**
  - Dashboard (optional)
  - Experiences (list)
  - Pending Approvals
  - Categories & Tags (Vibes/Occasions/Curated Days)
  - Slots
  - Add-ons
  - Policies
  - Bookings
  - Tickets (QR)
  - Preference Questionnaire
    - Questions
    - Options
    - Answers / Completion

> You can start MVP with only: Experiences, Bookings, Policies, Questionnaire.

---

## 2) Routes (routes/web.php)

Add an `admin/experience` route group.

```php
use App\Http\Controllers\Admin\Experience\ExperienceController;
use App\Http\Controllers\Admin\Experience\ExperienceApprovalController;
use App\Http\Controllers\Admin\Experience\ExperienceCategoryController;
use App\Http\Controllers\Admin\Experience\ExperienceSlotController;
use App\Http\Controllers\Admin\Experience\ExperienceAddonController;
use App\Http\Controllers\Admin\Experience\ExperiencePolicyController;
use App\Http\Controllers\Admin\Experience\ExperienceBookingController;
use App\Http\Controllers\Admin\Experience\ExperienceTicketController;
use App\Http\Controllers\Admin\Experience\PreferenceQuestionController;
use App\Http\Controllers\Admin\Experience\PreferenceOptionController;
use App\Http\Controllers\Admin\Experience\PreferenceAnswerController;

Route::prefix('admin')
    ->middleware(['auth', 'is_admin'])   // adjust to your middleware name
    ->group(function () {

        Route::prefix('experience')->name('admin.experience.')->group(function () {

            // Experiences
            Route::get('/', [ExperienceController::class, 'index'])->name('index');
            Route::get('/create', [ExperienceController::class, 'create'])->name('create');
            Route::post('/', [ExperienceController::class, 'store'])->name('store');
            Route::get('/{experience}', [ExperienceController::class, 'show'])->name('show');
            Route::get('/{experience}/edit', [ExperienceController::class, 'edit'])->name('edit');
            Route::put('/{experience}', [ExperienceController::class, 'update'])->name('update');
            Route::patch('/{experience}/toggle-status', [ExperienceController::class, 'toggleStatus'])->name('toggleStatus');

            // Approvals
            Route::get('/approvals/pending', [ExperienceApprovalController::class, 'pending'])->name('approvals.pending');
            Route::patch('/approvals/{experience}/approve', [ExperienceApprovalController::class, 'approve'])->name('approvals.approve');
            Route::patch('/approvals/{experience}/reject', [ExperienceApprovalController::class, 'reject'])->name('approvals.reject');

            // Categories & Tags
            Route::get('/categories', [ExperienceCategoryController::class, 'index'])->name('categories.index');
            Route::post('/categories', [ExperienceCategoryController::class, 'store'])->name('categories.store');
            Route::put('/categories/{category}', [ExperienceCategoryController::class, 'update'])->name('categories.update');
            Route::patch('/categories/{category}/toggle', [ExperienceCategoryController::class, 'toggle'])->name('categories.toggle');

            // Slots
            Route::get('/slots', [ExperienceSlotController::class, 'index'])->name('slots.index');
            Route::get('/experiences/{experience}/slots', [ExperienceSlotController::class, 'byExperience'])->name('slots.byExperience');
            Route::post('/experiences/{experience}/slots', [ExperienceSlotController::class, 'store'])->name('slots.store');
            Route::patch('/slots/{slot}/toggle', [ExperienceSlotController::class, 'toggle'])->name('slots.toggle');

            // Add-ons
            Route::get('/addons', [ExperienceAddonController::class, 'index'])->name('addons.index');
            Route::get('/experiences/{experience}/addons', [ExperienceAddonController::class, 'byExperience'])->name('addons.byExperience');
            Route::post('/experiences/{experience}/addons', [ExperienceAddonController::class, 'store'])->name('addons.store');
            Route::patch('/addons/{addon}/toggle', [ExperienceAddonController::class, 'toggle'])->name('addons.toggle');

            // Policies
            Route::get('/policies', [ExperiencePolicyController::class, 'index'])->name('policies.index');
            Route::post('/policies', [ExperiencePolicyController::class, 'store'])->name('policies.store');
            Route::patch('/policies/{policy}/toggle', [ExperiencePolicyController::class, 'toggle'])->name('policies.toggle');

            // Bookings
            Route::get('/bookings', [ExperienceBookingController::class, 'index'])->name('bookings.index');
            Route::get('/bookings/{booking}', [ExperienceBookingController::class, 'show'])->name('bookings.show');
            Route::patch('/bookings/{booking}/mark-used', [ExperienceBookingController::class, 'markUsed'])->name('bookings.markUsed');

            // Tickets
            Route::get('/tickets', [ExperienceTicketController::class, 'index'])->name('tickets.index');
            Route::get('/tickets/{ticket}', [ExperienceTicketController::class, 'show'])->name('tickets.show');
            Route::patch('/tickets/{ticket}/void', [ExperienceTicketController::class, 'void'])->name('tickets.void');

            // Preference Questionnaire
            Route::get('/preferences/questions', [PreferenceQuestionController::class, 'index'])->name('preferences.questions.index');
            Route::post('/preferences/questions', [PreferenceQuestionController::class, 'store'])->name('preferences.questions.store');
            Route::put('/preferences/questions/{question}', [PreferenceQuestionController::class, 'update'])->name('preferences.questions.update');
            Route::patch('/preferences/questions/{question}/toggle', [PreferenceQuestionController::class, 'toggle'])->name('preferences.questions.toggle');

            Route::get('/preferences/options', [PreferenceOptionController::class, 'index'])->name('preferences.options.index');
            Route::post('/preferences/options', [PreferenceOptionController::class, 'store'])->name('preferences.options.store');
            Route::put('/preferences/options/{option}', [PreferenceOptionController::class, 'update'])->name('preferences.options.update');
            Route::patch('/preferences/options/{option}/toggle', [PreferenceOptionController::class, 'toggle'])->name('preferences.options.toggle');

            Route::get('/preferences/answers', [PreferenceAnswerController::class, 'index'])->name('preferences.answers.index');
        });
    });
````

---

## 3) Sidebar UI (Blade)

### 3.1 Find your sidebar file

Common locations:

* `resources/views/admin/layouts/sidebar.blade.php`
* `resources/views/layouts/admin/sidebar.blade.php`
* `resources/views/partials/sidebar.blade.php`

### 3.2 Add Experience dropdown below Products

Insert this block directly after your Products section.

> Adjust classes to match your current HTML/CSS.

```blade
{{-- Experience Menu --}}
<li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#experienceMenu"
       role="button"
       aria-expanded="{{ request()->is('admin/experience*') ? 'true' : 'false' }}"
       aria-controls="experienceMenu">
        <span>
            <i class="bi bi-stars me-2"></i> Experience
        </span>
        <i class="bi bi-chevron-down"></i>
    </a>

    <div class="collapse {{ request()->is('admin/experience*') ? 'show' : '' }}" id="experienceMenu">
        <ul class="nav flex-column ms-3">

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.index') ? 'active' : '' }}"
                   href="{{ route('admin.experience.index') }}">
                    Experiences
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.approvals.pending') ? 'active' : '' }}"
                   href="{{ route('admin.experience.approvals.pending') }}">
                    Pending Approvals
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.categories.index') ? 'active' : '' }}"
                   href="{{ route('admin.experience.categories.index') }}">
                    Categories & Tags
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.slots.index') ? 'active' : '' }}"
                   href="{{ route('admin.experience.slots.index') }}">
                    Slots
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.addons.index') ? 'active' : '' }}"
                   href="{{ route('admin.experience.addons.index') }}">
                    Add-ons
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.policies.index') ? 'active' : '' }}"
                   href="{{ route('admin.experience.policies.index') }}">
                    Policies
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.bookings.index') ? 'active' : '' }}"
                   href="{{ route('admin.experience.bookings.index') }}">
                    Bookings
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.tickets.index') ? 'active' : '' }}"
                   href="{{ route('admin.experience.tickets.index') }}">
                    Tickets / QR
                </a>
            </li>

            <li class="nav-item mt-2">
                <div class="text-muted small px-2">Preference Questionnaire</div>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.preferences.questions.index') ? 'active' : '' }}"
                   href="{{ route('admin.experience.preferences.questions.index') }}">
                    Questions
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.preferences.options.index') ? 'active' : '' }}"
                   href="{{ route('admin.experience.preferences.options.index') }}">
                    Options
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.experience.preferences.answers.index') ? 'active' : '' }}"
                   href="{{ route('admin.experience.preferences.answers.index') }}">
                    Answers / Completion
                </a>
            </li>

        </ul>
    </div>
</li>
```

**Bootstrap note:** This uses Bootstrap 5 collapse (`data-bs-toggle="collapse"`). If your template uses a different collapse system, adjust accordingly.

---

## 4) Controllers & Views (minimum pages)

Create folder structure:

* `app/Http/Controllers/Admin/Experience/`
* `resources/views/admin/experience/`

Minimum controllers:

* `ExperienceController@index` -> list experiences
* `ExperienceApprovalController@pending` -> show pending
* `ExperienceCategoryController@index` -> manage categories/tags
* `ExperienceBookingController@index` -> bookings list
* `PreferenceQuestionController@index` -> questions list

Minimum views:

* `resources/views/admin/experience/index.blade.php`
* `resources/views/admin/experience/approvals/pending.blade.php`
* `resources/views/admin/experience/categories/index.blade.php`
* `resources/views/admin/experience/bookings/index.blade.php`
* `resources/views/admin/experience/preferences/questions/index.blade.php`
* `resources/views/admin/experience/preferences/options/index.blade.php`
* `resources/views/admin/experience/preferences/answers/index.blade.php`

---

## 5) Permissions (recommended)

If you have roles:

* `experience_manage` for Experiences/Categories/Policies
* `experience_support` for Bookings/Tickets
* `experience_marketing` for Questionnaire

In controllers, gate actions:

* approve/reject -> superadmin only
* void ticket -> superadmin only

---

## 6) Quick Testing Checklist

1. Refresh admin dashboard
2. Verify Experience appears under Products
3. Click Experience → submenu expands
4. Check active route highlighting works on each page
5. Ensure `request()->is('admin/experience*')` keeps menu open while inside Experience module
6. Verify middleware protects routes

---

## 7) MVP Submenu (if you want fewer items now)

Start with only these 4:

* Experiences
* Pending Approvals
* Bookings
* Preference Questionnaire (Questions + Options)

Add the rest later.

---

End of Document

```

### What you do next (very direct)
1) Add the **route group** (section 2)  
2) Add the **sidebar dropdown Blade** (section 3)  
3) Create at least the `ExperienceController@index` + a simple blade view so links don’t 404.

