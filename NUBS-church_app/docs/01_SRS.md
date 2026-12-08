# Software Requirements Specification — NUBS Church Management System
Version 1.0 · Team: ________ (4–5 members) · Course: ICT243 / Software Engineering group project

## 1. Introduction
**Problem.** Campus fellowship leaders (NUBS, AAMUSTED chapter) track members, attendance and offerings in notebooks and WhatsApp. Records get lost, absent members are not followed up, and members get no confirmation of money given.
**Purpose.** A small web system that keeps these records in one database and notifies members by SMS.
**Users.** *Administrator* (executive/secretary — logs in and operates everything). *Member* (receives SMS only; no login in v1).
**Scope (5 core features).** F1 Members & departments · F2 Events & attendance · F3 Contributions · F4 SMS notifications · F5 Reports.
**Out of scope v1.** Member self-service login, online payments, multi-church tenancy, role hierarchy.

## 2. Overall description
- Web application, PHP 8 + MySQL, runs on XAMPP or shared hosting; used from phone or laptop browsers.
- **External service:** Arkesel SMS API (HTTPS). A sandbox mode removes the dependency for demos/testing.
- Assumptions: members have Ghana mobile numbers; the admin has internet during SMS sending.

## 3. Functional requirements
| ID | Requirement | Priority |
|---|---|---|
| FR-1 | Admin can log in with username/password; unauthenticated users are redirected to login. | Must |
| FR-2 | Admin can create, view, search, edit, delete members (name, gender, DOB, phone, address, department). | Must |
| FR-3 | Admin can manage departments and their leaders. | Must |
| FR-4 | Admin can create/edit/delete events (name, date, type). | Must |
| FR-5 | Admin can record each member's attendance (Present/Absent) per event; one record per member per event. | Must |
| FR-6 | Admin can record contributions (Tithe/Offering/Pledge, amount > 0, date) and filter/search them. | Must |
| FR-7 | Admin can send an SMS event reminder to all members or one department. | Must |
| FR-8 | Admin can send an SMS follow-up to all members marked Absent for an event. | Should |
| FR-9 | Saving a contribution can optionally send an SMS receipt to the giver. | Should |
| FR-10 | Every SMS attempt (sent/failed/invalid number) is stored and viewable in a log. | Must |
| FR-11 | Phone numbers are normalised to international format (233XXXXXXXXX); invalid numbers are skipped and logged, not sent. | Must |
| FR-12 | Admin can view reports: attendance by event, contributions by type/member/period. | Should |

## 4. Non-functional requirements
| ID | Requirement |
|---|---|
| NFR-1 Security | Passwords stored as bcrypt hashes; all SQL via prepared statements; output HTML-escaped; CSRF token on login and SMS forms; API key kept in environment variables, not source. |
| NFR-2 Reliability | An SMS gateway failure must not break the page or lose the record being saved. |
| NFR-3 Usability | A new admin can send a reminder in ≤ 5 clicks; layout usable at 360 px width. |
| NFR-4 Performance | Pages load < 2 s with 1,000 members; a 100-recipient SMS batch completes < 60 s. |
| NFR-5 Maintainability | External service behind an interface (`SmsGateway`) so providers can be swapped; ≥ 1 automated test suite. |
| NFR-6 Privacy | Phone numbers and giving records visible only after login; SMS texts avoid amounts except in the giver's own receipt. |

## 4. Use cases (summary)
UC-1 Log in · UC-2 Manage members · UC-3 Record attendance · UC-4 Record contribution (+ optional SMS receipt) · UC-5 Send event reminder · UC-6 Message absentees · UC-7 Review SMS log · UC-8 View reports.

**UC-5 Send event reminder — main flow:** Admin opens *SMS* → selects event and audience → confirms → system builds one message per member, normalises numbers, calls gateway, logs result → summary "N sent, M failed, K skipped".
**Alternate:** gateway error → message logged as *failed*, batch continues. Invalid number → *invalid_number*, no call made.

## 5. Acceptance criteria (examples)
- FR-11: input `0244123456` → gateway receives `233244123456`; input `02441` → no gateway call, log row `invalid_number`.
- FR-5: saving a second record for the same member+event shows "already marked" and creates no row.
- FR-1: visiting `members.php` without a session redirects to `login.php`.
