
# 📘 TOONGA

## APP VERSION CONTROL & FORCE UPDATE

### (Android & iOS – FINAL DOCUMENTATION)

---

## 1. PURPOSE

This document defines how Toonga enforces **minimum supported app versions** and **optional updates** for **Android (Play Store)** and **iOS (App Store)** using a **backend-controlled mechanism**.

The system ensures:

* Outdated apps can be blocked instantly
* Users are redirected to the store when required
* No app redeploy is needed to enforce updates
* Works identically on Android and iOS

---

## 2. CORE PRINCIPLE (MANDATORY)

> **Versions are stored as semantic version strings (e.g. `1.1.1`)
> BUT must NEVER be compared as plain strings.**

All version comparisons **MUST** use semantic version comparison utilities.

---

## 3. VERSION RULES (AUTHORITATIVE LOGIC)

| Condition                           | Result                     |
| ----------------------------------- | -------------------------- |
| app_version < min_supported_version | ❌ FORCE UPDATE (block app) |
| app_version < latest_version        | ⚠️ OPTIONAL UPDATE         |
| app_version ≥ latest_version        | ✅ ALLOW APP                |

This logic applies to **both Android and iOS**.

---

## 4. VERSION FORMAT (STRICT RULE)

### ✅ Allowed format

```
MAJOR.MINOR.PATCH
Example: 1.1.1
```

### ❌ Not allowed

* String comparison (`"1.10.0" < "1.2.0"`)
* Equality-only checks (`version != required`)
* Custom parsing logic

---

## 5. BACKEND IMPLEMENTATION (Laravel)

### 5.1 Database Table

**Table:** `app_versions`

```sql
CREATE TABLE app_versions (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  platform ENUM('android','ios') NOT NULL,
  min_supported_version VARCHAR(20) NOT NULL,
  latest_version VARCHAR(20) NOT NULL,
  store_url VARCHAR(255) NOT NULL,
  update_message VARCHAR(255) DEFAULT 'Please update the app to continue',
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### Example records

| platform | min_supported | latest |
| -------- | ------------- | ------ |
| android  | 1.1.1         | 1.2.0  |
| ios      | 1.1.0         | 1.2.0  |

---

### 5.2 API Endpoint

```
POST /api/app/version-check
```

**Request**

```json
{
  "platform": "android",
  "version": "1.1.0"
}
```

---

### 5.3 Backend Comparison Logic (MANDATORY)

```php
public function checkVersion(Request $request)
{
    $platform = $request->platform;
    $clientVersion = $request->version;

    $config = AppVersion::where('platform', $platform)->first();

    if (!$config) {
        return response()->json(['status' => 'allowed']);
    }

    // ❗ DO NOT USE STRING COMPARISON
    if (version_compare($clientVersion, $config->min_supported_version, '<')) {
        return response()->json([
            'status' => 'force_update',
            'store_url' => $config->store_url,
            'message' => $config->update_message,
        ]);
    }

    if (version_compare($clientVersion, $config->latest_version, '<')) {
        return response()->json([
            'status' => 'optional_update',
            'store_url' => $config->store_url,
            'message' => 'A newer version is available',
        ]);
    }

    return response()->json(['status' => 'allowed']);
}
```

✔ `version_compare()` is **REQUIRED**
✔ Raw string comparison is **FORBIDDEN**

---

## 6. MOBILE APP IMPLEMENTATION (Flutter – Android & iOS)

### 6.1 Retrieve App Version

```dart
final info = await PackageInfo.fromPlatform();
final String appVersion = info.version; // e.g. "1.1.0"
```

---

### 6.2 Send Version to Backend

```json
{
  "platform": "android",
  "version": "1.1.0"
}
```

---

### 6.3 Interpret Backend Response

| status          | App behavior                  |
| --------------- | ----------------------------- |
| allowed         | Continue app                  |
| optional_update | Show skippable update dialog  |
| force_update    | Block app + redirect to store |

---

## 7. MOBILE VERSION COMPARISON RULE

### ❌ NEVER DO THIS

```dart
if (clientVersion < requiredVersion) { }
```

### ✅ ALWAYS DO THIS

```dart
import 'package:version/version.dart';

final client = Version.parse(clientVersion);
final required = Version.parse(requiredVersion);

if (client < required) {
  // force update
}
```

✔ Correct semantic comparison
✔ Works on Android & iOS
✔ Handles `1.10.0` vs `1.2.0`

---

## 8. UI RULES

### 8.1 FORCE UPDATE (BLOCKING)

* No back button
* No skip
* App cannot continue

```dart
WillPopScope(
  onWillPop: () async => false,
  child: AlertDialog(
    title: Text('Update Required'),
    content: Text(message),
    actions: [
      ElevatedButton(
        onPressed: () => launchUrl(storeUrl),
        child: Text('Update Now'),
      ),
    ],
  ),
);
```

---

### 8.2 OPTIONAL UPDATE

* User may skip
* Non-blocking

---

## 9. STORE LINKS

### Android

```
https://play.google.com/store/apps/details?id=com.toongapp
```

### iOS

```
https://apps.apple.com/app/idYOUR_APP_ID
```

---

## 10. FAIL-SAFE RULE (MANDATORY)

If:

* API unreachable
* Network unavailable

➡️ **ALLOW APP TO OPEN**

Never block users due to connectivity issues.

---

## 11. FINAL ENFORCED RULES (SUMMARY)

✅ Versions stored as `1.1.1`
❌ Never compared as strings
✅ Semantic comparison only
✅ Backend is source of truth
✅ Android & iOS supported
✅ Apple & Google compliant

---

