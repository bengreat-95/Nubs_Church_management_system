# Risk Register & Sprint Plans

## Risk register  (Likelihood/Impact: 1 low – 5 high; Score = L × I)
| ID | Risk | L | I | Score | Mitigation | Owner (role) |
|---|---|---|---|---|---|---|
| R-01 | Member drops out / inactive in team | 3 | 4 | 12 | Weekly stand-up; every task has a backup person; roles rotate | Project manager |
| R-02 | SMS provider down, out of credit, or API changes | 3 | 4 | 12 | Gateway interface; sandbox mode for demo; top up credit week 6 | Lead developer |
| R-03 | API key leaked on GitHub | 2 | 5 | 10 | Keys only in env vars; `.gitignore`; rotate key if exposed | Lead developer |
| R-04 | Real members' data exposed (phones, giving) | 2 | 5 | 10 | Login required; demo uses seed data only; bcrypt; prepared statements | Lead developer |
| R-05 | Merge conflicts / one person commits everything | 4 | 3 | 12 | Branch-per-feature, PR reviews, commit-by-everyone rule | Project manager |
| R-06 | Demo internet/Wi-Fi fails | 3 | 4 | 12 | Sandbox mode + pre-recorded screen capture backup | Tester |
| R-07 | Underestimated scope (docs take longer than code) | 4 | 3 | 12 | Docs lead starts week 1; code freeze week 7 | Documentation lead |
| R-08 | Invalid phone numbers cause failed sends | 4 | 2 | 8 | Normalisation + `invalid_number` status (tested TC-01–07) | Tester |
| R-09 | Bugs found late | 3 | 4 | 12 | Automated tests run before each merge; manual test round each sprint | Tester |
| R-10 | Power cuts / lost laptop work | 3 | 3 | 9 | Push to GitHub daily | All |

## Roles rotation  (rotate every 3 weeks; fill names)
| | Weeks 1–3 | Weeks 4–6 | Weeks 7–8 |
|---|---|---|---|
| Project manager | Member A | Member B | Member C |
| Lead developer | Member B | Member C | Member D |
| Tester | Member C | Member D | Member A |
| Documentation lead | Member D | Member A | Member B |
(5th member: backup/DB specialist throughout.)

## Sprint plans (1 week each)
| Sprint | Goal | Deliverables | Definition of done |
|---|---|---|---|
| 1 (W1) | Plan & baseline | Repo + branching rules; problem statement; draft SRS; app runs on every laptop | Every member has committed once |
| 2 (W2) | Data layer | Final ERD; schema + seed; members/departments CRUD verified | Import script works on a clean machine |
| 3 (W3) | Events, attendance, contributions | CRUD + validation; UML use-case & class diagrams | Manual tests M-04…M-06 pass |
| 4 (W4) | Security | bcrypt login, CSRF, remove hard-coded password; role handover | TC-18…23 pass |
| 5 (W5) | External service | SMS gateway, phone normalisation, templates, sms_log | TC-01…17 pass; sandbox demo works |
| 6 (W6) | SMS UI + hardening | Reminder/absence/receipt flows; convert delete links to POST; reports polish | M-07…M-11 pass |
| 7 (W7) | Test & freeze | Live SMS test (M-12/13); full manual test round; fix bugs; code freeze | Test results recorded in the test plan |
| 8 (W8) | Submit | Final docs, slides, 10-min demo rehearsal, reflections | Submission checklist complete |

## Submission checklist
☐ GitHub repo, commits from every member ☐ SRS, UML, design (`docs/01–02`) ☐ Test plan + results (`docs/03`, `tests/`) ☐ Risk register + sprints (this file) ☐ Demo + slides (`docs/05`) ☐ Individual reflections
