## Reels API (Mobile)

Base URLs  
- Production: `https://toonga.app/api`  
- Local: `http://127.0.0.1:8000/api`

Auth  
- Public for viewing/listing.  
- Bearer token required for like / add comment (and any future save/buy actions).

Feature flag  
- `GET /reels/status` → `{ enabled: boolean, message: string }` (403 if Night Life category disabled).

Public endpoints  
- `GET /reels` — List approved/active reels. Query: `active_only` (optional).  
  - Response: `{ data: [ { id, title, description, video_url, video_type, views_count, likes_count, comments_count, vendor, product, offer, is_liked_by_user?, is_following_vendor? } ] }`  
  - `is_liked_by_user` / `is_following_vendor` only present when authenticated.
- `GET /reels/{id}` — Reel detail (same fields as list). 404 if not found; 403 if feature disabled.
- `POST /reels/{id}/view` — Increment view after watch. Response: `{ success: true, views_count }`.
- `GET /reels/{id}/comments` — List comments. Response: `[ { id, comment, user: { id|null, name, email|null }, created_at } ]`.

User actions (auth)  
- `POST /reels/{id}/like` — Toggle like. Requires `Authorization: Bearer <token>`. Response: `{ success: true, is_liked, likes_count }`.
- `POST /reels/{id}/comments` — Add comment. Body: `comment` (string, required, max 500), `guest_name` (optional). Auth required unless you permit guest comments. Response: `{ success: true, data: { id, comment, user, created_at } }`.

Notes for the player  
- `video_url` points to server-hosted file for inline playback when `video_type` is `local`. If `video_type` is an external source (e.g., youtube), open externally.  
- All endpoints return 403 if the Night Life category is inactive.  
- Path params are numeric reel IDs.  
- Views should be counted after ~2s watch using `POST /reels/{id}/view`.  
- Use Bearer token to populate `is_liked_by_user` / `is_following_vendor` in list/detail responses.
