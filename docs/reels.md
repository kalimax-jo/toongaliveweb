# Reels API (Public/Mobile)

Feature gate: Night Life category must be active; otherwise returns 403 `{ "message": "Reels feature is currently unavailable" }`.

Base URL: `/api/public/reels`

## Endpoints
- `GET /api/public/reels`
  - Params: `active_only` (bool, optional) to filter active reels.
  - Auth: optional; when authenticated (Sanctum/session), adds personalization order and flags `is_liked_by_user`, `is_following_vendor`.
  - Response: `{ data: [reel...] }`

- `GET /api/public/reels/{id}`
  - Params: `active_only` (bool, optional).
  - Returns a single reel; includes like/follow flags when authed.

- `POST /api/public/reels/{id}/like`
  - Auth required.
  - Toggles like; returns `{ success, is_liked, likes_count }`.

- `POST /api/public/reels/{id}/view`
  - Increments `views_count`; returns `{ success, views_count }`.

- `GET /api/public/reels/{id}/comments`
  - Returns comments with user info.

- `POST /api/public/reels/{id}/comments`
  - Body: `comment` (required), `guest_name` (optional if unauth).
  - Auth: optional (guests allowed); returns created comment.

- `GET /api/public/reels/status`
  - Returns `{ enabled: bool, message: string }`.

## Reel Fields (typical)
- Core: `id`, `title`, `description`, `created_at`, `views_count`, `likes_count`, `comments_count`, `status`, `is_active` (if column exists).
- Vendor: `vendor_id`, `vendor`, `vendorProfile`.
- Product: `linked_product_id`, `product` (with `currency`, `vendor`).
- Offer: `offer` (with `product`, `vendor`) if present.
- Media: `video_url` / `image_url` (as defined on the `Reel` model).
- Personalization flags: `is_liked_by_user` (bool, auth only), `is_following_vendor` (bool, auth only).
- Ordering: if authed, includes personalization score; otherwise ordered by `created_at` desc.

## Examples (local)
```bash
curl "http://localhost:8000/api/public/reels?active_only=1" -H "Accept: application/json"
curl "http://localhost:8000/api/public/reels/123" -H "Accept: application/json"
curl -X POST "http://localhost:8000/api/public/reels/123/like" -H "Accept: application/json" -b "laravel_session=..."
curl -X POST "http://localhost:8000/api/public/reels/123/comments" -H "Accept: application/json" -d "comment=Nice!"
```

## Notes
- Requires Night Life category to be active; otherwise 403.
- Use auth for like/follow flags and toggling.
- `active_only` can enforce `is_active` where the column exists.
