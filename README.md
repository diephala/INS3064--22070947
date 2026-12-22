# Week 02 - S02 Applied to Project: Campus Services Booking Policy

## Task

Implement a pure PHP domain-rule function for Campus Services Booking with boundary inputs and accessible visual pass/fail feedback.

- **Domain rule:** A student who already booked 2 peak-hour slots this week must have their 3rd peak-hour booking rejected.
- **Output:** Deterministic PHP decision result + color-coded accessible badge (icon + text + distinct border, not color-only).

## Files

| File                      | Purpose                                                                 |
| ------------------------- | ----------------------------------------------------------------------- |
| `booking_policy.php`      | Pure PHP domain-rule function (`evaluatePeakBookingPolicy`) + badge helper |
| `test_booking_policy.php` | Boundary test runner (valid, boundary, invalid) with visual pass/fail table |

## How to run

1. Start Apache in XAMPP.
2. Copy the folder into `htdocs` (e.g., `htdocs/week02/`).
3. Open `http://localhost/week02/test_booking_policy.php` in a browser.

## Boundary test summary

| ID  | Category | Booked Peak | Slot Type | Max Quota | Expected | Rule Checked                              |
| --- | -------- | ----------- | --------- | --------- | -------- | ----------------------------------------- |
| T1  | Valid    | 0           | Peak      | 2         | ALLOW    | 1st peak slot allowed                     |
| T2  | Valid    | 0           | Off-peak  | 2         | ALLOW    | Off-peak booking allowed                  |
| T3  | Valid    | 2           | Off-peak  | 2         | ALLOW    | Off-peak unaffected by peak quota         |
| T4  | Boundary | 1           | Peak      | 2         | ALLOW    | 2nd peak slot allowed (upper valid edge)  |
| T5  | Boundary | 2           | Peak      | 2         | REJECT   | 3rd peak slot rejected (quota exceeded)   |
| T6  | Boundary | 3           | Peak      | 2         | REJECT   | Above weekly peak limit rejected          |
| T7  | Invalid  | -1          | Peak      | 2         | INVALID  | Negative booked count rejected            |
| T8  | Invalid  | -2          | Off-peak  | 2         | INVALID  | Negative booked count rejected (off-peak) |
| T9  | Invalid  | 0           | Peak      | 0         | INVALID  | Non-positive quota configuration rejected |

## What I built

- Pure deterministic function `evaluatePeakBookingPolicy()` with strict types and no side effects (no DB, no globals, no `time()`).
- Accessible visual badges combining color, icon (`✓`, `✕`, `!`), border style, text label, and `aria-label`.
- Automated boundary test table covering valid, boundary, and invalid cases with live PASS/FAIL badges.

## What I learned

- Keeping domain logic pure makes boundary conditions easy to test deterministically.
- Designing status feedback that works without relying on color alone (icons, border styles, and explicit labels).

## Problems and how I solved them

- Write here any real problem you had.

## Demo video

<YouTube URL>
