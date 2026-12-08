# NUBS Church Management System (with SMS notifications)

Small PHP + MySQL web app for the NUBS (AAMUSTED chapter) church community.
Core features: **(1)** Members & departments, **(2)** Events & attendance, **(3)** Contributions,
**(4)** SMS notifications (external service: Arkesel), **(5)** Reports. Admin login with hashed passwords.

## Run it (XAMPP / any PHP 8+ with MySQL)
1. Copy this folder into `htdocs/`. Start Apache + MySQL.
2. Import `sql/NUBS_church_db.sql` in phpMyAdmin (already imported the old version? run `sql/migration_v2.sql` instead).
3. Open `http://localhost/NUBS-church_app/` — login **Groupone / NUBS@2026**. Change it afterwards:
   `php -r "echo password_hash('NewPassword', PASSWORD_BCRYPT);"` then
   `UPDATE app_user SET password_hash='<hash>' WHERE username='Groupone';`

## SMS (external service)
Default is **sandbox** mode: messages are logged on the *SMS* page but nothing is sent — safe for demos.
To send real texts, create an Arkesel account and set environment variables (never commit the key):
```
NUBS_SMS_MODE=live
NUBS_SMS_API_KEY=your-key
NUBS_SMS_SENDER=NUBS
```
Uses: event reminders (all members or one department), absence follow-ups, and an optional SMS receipt when a contribution is saved.

## Automated tests
`php tests/run_tests.php` — 23 tests, no database server needed (uses in-memory SQLite). Exit code 0 = pass.

## Folder map
`*.php` page controllers · `views/` HTML templates · `includes/` db, auth (+CSRF), phone, sms · `sql/` schema · `tests/` · `docs/` submission documents.

## Team workflow (needed for "commit history from every member")
Each member clones the repo, works on a branch (`feature/<name>-<task>`), commits under their own GitHub identity
(`git config user.name/email`), and opens a pull request reviewed by another member. Do not commit one big zip from a single laptop.
