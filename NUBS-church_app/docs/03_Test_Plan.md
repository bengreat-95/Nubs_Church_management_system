# Test Plan & Results

**Strategy.** (1) Automated unit/integration tests for logic that can break silently (phone formats, message templates, SMS send+log, authentication, CSRF). (2) Manual system tests for pages and flows. (3) Live SMS smoke test with one real number before the demo.
**Environment.** PHP 8.3, SQLite in-memory (automated); XAMPP PHP 8 + MySQL 8 (manual). **Run:** `php tests/run_tests.php`.

## A. Automated tests — results (executed, 23/23 passed)
| ID | Covers | Result |
|---|---|---|
| TC-01–07 | FR-11 phone normalisation (0XX, +233, 9-digit, 00233, too short, bad prefix, null/empty) | PASS |
| TC-08–10 | FR-7/8/9 message content and 160-char limit | PASS |
| TC-11–15 | FR-10/11 send → gateway receives 233… number; invalid number skipped with no gateway call; gateway failure recorded; every attempt logged | PASS |
| TC-16–17 | Sandbox gateway selection (NFR-2/5) | PASS |
| TC-18–21 | FR-1 login: right/wrong password, unknown user, SQL-injection string | PASS |
| TC-22–23 | NFR-1 CSRF valid/forged token | PASS |

## B. Manual test cases — to execute on the MySQL build (record Pass/Fail + tester + date)
| ID | Steps | Expected | Result |
|---|---|---|---|
| M-01 | Open `members.php` while logged out | Redirect to login | ☐ |
| M-02 | Login Groupone / NUBS@2026 | Dashboard shown | ☐ |
| M-03 | Login with wrong password | Error, stays on login | ☐ |
| M-04 | Add member with phone `0244123456` | Appears in list | ☐ |
| M-05 | Record same member+event attendance twice | "Already marked" error | ☐ |
| M-06 | Add contribution of `-5` | Rejected (amount must be positive) | ☐ |
| M-07 | Add contribution with "Send SMS receipt" ticked (sandbox) | Success message + row in SMS log (type receipt) | ☐ |
| M-08 | SMS page → reminder, All members | Summary line; 20 log rows (sandbox) | ☐ |
| M-09 | SMS page → absentees for 5 Jul service | Only Absent members logged (2 in seed data) | ☐ |
| M-10 | Member with phone `abc` then send reminder | That row `invalid_number`; others sent | ☐ |
| M-11 | Submit SMS form with tampered `csrf` value | "Session expired" error, nothing sent | ☐ |
| M-12 | Live mode, one real number, reminder to one department | Phone receives text; log status `sent` | ☐ |
| M-13 | Live mode with wrong API key | Log status `failed`; page still works | ☐ |
| M-14 | View at 360 px width (browser dev tools) | No horizontal scroll on forms | ☐ |

## C. Exit criteria
All automated tests pass; all *Must* requirements verified by at least one passing test; no open high-severity defects.
