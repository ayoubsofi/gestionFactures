---
name: testing-pharmafefo
description: Test the PharmaFEFO pharmacy dashboard end-to-end. Use when verifying FEFO UI, stock entry, dispensing, alerts, or analytics changes.
---

# Testing PharmaFEFO

## Prerequisites

- PHP CLI installed (`php -v` to check, install with `sudo apt-get install -y php-cli`)
- No database or composer dependencies needed — all data is mock

## Start Local Server

```bash
cd pharmafefo && php -S localhost:8080
```

## Pages to Test

| Page | URL | Key Assertions |
|------|-----|----------------|
| Dashboard | `/index.php` | KPI cards show non-zero values, table has medication rows, FEFO suggestion panel shows soonest-expiry batch |
| Dispensing | `/dispensing.php` | FEFO RECOMMENDED card visible, batches sorted by expiry, search filters correctly |
| Alerts | `/alerts.php` | 5-level severity board (Safe/Caution/Warning/Critical/Expired), charts render, notifications show |
| Stock Entry | `/stock-entry.php` | Empty form validation fires, future date shows live FEFO feedback, Preview updates classification panel |
| Analytics | `/analytics.php` | Loss KPIs show MAD values, charts render (line + bar), Top 10 table has data, export buttons present |

## Testing Approach

1. Verify all 5 pages return HTTP 200: `for p in index dispensing alerts stock-entry analytics; do curl -s -o /dev/null -w "%{http_code} $p\n" http://localhost:8080/$p.php; done`
2. Open browser, navigate each page via sidebar
3. On Dispensing: test search with a medication name (e.g. "Amoxicillin")
4. On Stock Entry: test validation by clicking Preview with empty fields, then fill form with future date and verify FEFO classification preview updates
5. Check that expiry date computations are correct relative to today's date (days_left values change daily)

## Notes

- Mock data is in `pharmafefo/includes/data.php` — 20 medication batches with fixed expiry dates
- Some batches may become "Expired" as time passes (dates are hardcoded to 2026)
- Tailwind CSS loaded via CDN, Chart.js via CDN — internet connection required
- No authentication or login needed

## Devin Secrets Needed

None — this is a static PHP app with mock data.
