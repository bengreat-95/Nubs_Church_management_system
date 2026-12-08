# 10-Minute Demo Script & Slide Outline

| Min | Slide / action | Speaker (role) |
|---|---|---|
| 0:00–1:00 | **Problem**: notebooks + WhatsApp → lost records, no follow-up, no receipts | PM |
| 1:00–2:00 | **Solution & 5 features**; architecture picture (UML class/ER) | Lead dev |
| 2:00–3:30 | **Live**: login → add member → create event → record attendance | Lead dev |
| 3:30–5:30 | **Live (external service)**: save a contribution with SMS receipt; message absentees; show phone receiving text + SMS log | Tester |
| 5:30–6:30 | **Security**: bcrypt, CSRF, env-var key (show `config.php`, no key on screen) | Lead dev |
| 6:30–8:00 | **Testing**: run `php tests/run_tests.php` live → 23 passed; manual test results | Tester |
| 8:00–9:00 | **Process**: sprint board, risk register top 3, commit graph showing all members | PM / Docs |
| 9:00–10:00 | Lessons, limitations, next steps | Docs lead |
Backup: screen recording of the live SMS step; sandbox mode if internet fails.

---
# Individual Reflection (one page) — template
**Name / ID / role(s) held:** ______

1. **My contribution** (2–3 concrete items with commit/PR links).
2. **Link to Unit 1 — e.g. Database Concepts & Design:** how normalisation, foreign keys and constraints (`UNIQUE(member_id,event_id)`, `CHECK(amount>0)`, `ON DELETE` rules) shaped the design; what I would change in the ERD.
3. **Link to Unit 2 — e.g. Software Engineering / Web Programming:** how requirements → UML → tests traced through (e.g. FR-11 → class diagram → TC-01–07); what I learnt about integrating an external API, security (bcrypt, CSRF, prepared statements) or sprint planning.
4. **What went wrong and what I learnt** (one real incident, e.g. merge conflict, invalid phone formats).
5. **What I would do differently.**
(Write in your own words — reflections are assessed individually.)
