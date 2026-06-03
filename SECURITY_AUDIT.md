# Security Audit Report — gestionFactures

## Summary

| Category | Severity | Status |
|---|---|---|
| No authentication on any route | **CRITICAL** | Fixed |
| `APP_DEBUG=true` as production default | **CRITICAL** | Fixed |
| Missing CSRF meta tag for AJAX | **HIGH** | Fixed |
| XSS via `onclick` handler in invoice list | **HIGH** | Fixed |
| Session encryption disabled | **MEDIUM** | Fixed |
| No rate limiting on routes | **MEDIUM** | Fixed |
| Secure cookie flag not set | **MEDIUM** | Fixed |
| No hardcoded secrets | LOW | Clean |
| No SQL injection | LOW | Clean |
| No raw unescaped Blade output | LOW | Clean |
| CORS configuration | LOW | N/A (no API routes) |

---

## CRITICAL Findings

### 1. No Authentication on Any Route
**File:** `routes/web.php`

All resource routes (`/factures/*`, `/fournisseur/*`) were publicly accessible — no `auth` middleware applied. Anyone on the network could view, create, modify, and delete all invoices and supplier data.

**Fix:** Wrapped all resource routes in `Route::middleware('auth')` group. Note: An auth scaffolding package (e.g. Laravel Breeze) must be installed to provide login/register pages.

### 2. `APP_DEBUG=true` Default
**File:** `.env.example`

The example env shipped with `APP_DEBUG=true`. If copied directly to production (common pattern), every error page exposes full stack traces, file paths, environment variables (including DB credentials), and SQL queries.

**Fix:** Changed to `APP_DEBUG=false`.

---

## HIGH Findings

### 3. Missing CSRF Meta Tag
**File:** `resources/views/layouts/master.blade.php`

The master layout lacked `<meta name="csrf-token">`. While the invoice create form includes `@csrf`, any AJAX requests (e.g. from `axios`, which is configured in `bootstrap.js` to look for this meta tag) would fail CSRF validation silently.

**Fix:** Added CSRF meta tag to `<head>`.

### 4. XSS in `onclick` Handler
**File:** `resources/views/factures/index.blade.php`

```html
onclick="openPDF('{{ asset('storage/' . $facture->scan_facture) }}')"
```

A malicious filename stored in the DB (e.g. `'); alert(document.cookie);//`) could escape the JS string context inside the HTML attribute and execute arbitrary JavaScript.

**Fix:** Replaced inline `onclick` with a `data-pdf-url` attribute (Blade-escaped by default) and attached a JS event listener that reads the sanitized attribute.

---

## MEDIUM Findings

### 5. Session Encryption Disabled
**File:** `.env.example`

`SESSION_ENCRYPT=false` means session data was stored in plain text.

**Fix:** Changed to `SESSION_ENCRYPT=true`.

### 6. No Rate Limiting
**File:** `bootstrap/app.php`

No `throttle` middleware was applied to any routes, allowing unlimited request flooding (brute-force attacks, scraping, DoS).

**Fix:** Added `throttle:60,1` (60 requests/minute) to the web middleware group.

### 7. Insecure Cookie Defaults
**File:** `.env.example`

`SESSION_SECURE_COOKIE` was not set, defaulting to `null`/`false`. Session cookies could be transmitted over plain HTTP.

**Fix:** Added `SESSION_SECURE_COOKIE=true`.

---

## Clean Areas (No Issues Found)

- **Hardcoded secrets:** All credentials use `env()` properly.
- **SQL injection:** Eloquent ORM used exclusively — no raw queries.
- **Blade escaping:** All output uses `{{ }}` (auto-escaped); no `{!! !!}`.
- **Mass assignment:** `$fillable` defined on all models.
- **File upload:** Validated with MIME-type + size constraints.
- **`.env` in `.gitignore`:** Yes, properly excluded from source control.
