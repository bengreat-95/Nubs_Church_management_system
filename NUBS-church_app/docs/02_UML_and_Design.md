# UML Diagrams & Design Document
(Diagrams are Mermaid — they render on GitHub; export to PNG via mermaid.live for slides.)

## 1. Use-case diagram
```mermaid
flowchart LR
  A([Administrator]) --- UC1(Log in)
  A --- UC2(Manage members & departments)
  A --- UC3(Manage events & attendance)
  A --- UC4(Record contributions)
  A --- UC5(Send SMS reminder / absence follow-up)
  A --- UC6(View SMS log & reports)
  UC4 -. optional .-> UC7(Send SMS receipt)
  UC5 --> G([Arkesel SMS API])
  UC7 --> G
  G --> M([Member's phone])
```

## 2. Class diagram (SMS and auth code)
```mermaid
classDiagram
  class SmsGateway { <<interface>> +send(to, message) array }
  class SandboxGateway { +send(to, message) array }
  class ArkeselGateway { -apiKey -sender -url +send(to, message) array }
  SmsGateway <|.. SandboxGateway
  SmsGateway <|.. ArkeselGateway
  class SmsService { +smsGateway() SmsGateway +buildReminderMessage() +buildAbsenceMessage() +buildReceiptMessage() +sendSmsAndLog() }
  class Phone { +normalizeGhanaPhone(raw) string|null }
  class Auth { +verifyCredentials(pdo,u,p) bool +csrfToken() +csrfValid() +requireLogin() }
  SmsService ..> SmsGateway
  SmsService ..> Phone
```

## 3. Sequence diagram — "Message absentees"
```mermaid
sequenceDiagram
  actor Admin
  participant Page as notifications.php
  participant DB as MySQL
  participant Svc as sms.php
  participant GW as Arkesel API
  Admin->>Page: POST action=absentees, event_id, csrf
  Page->>Page: csrfValid()
  Page->>DB: SELECT absent members for event
  loop each absent member
    Page->>Svc: sendSmsAndLog(member, message)
    Svc->>Svc: normalizeGhanaPhone()
    alt valid number
      Svc->>GW: GET /sms/api?action=send-sms
      GW-->>Svc: {code: ok}
    else invalid
      Svc->>Svc: skip (invalid_number)
    end
    Svc->>DB: INSERT sms_log
  end
  Page-->>Admin: "N sent, M failed, K skipped"
```

## 4. Entity-relationship diagram
```mermaid
erDiagram
  DEPARTMENT ||--o{ MEMBER : has
  MEMBER ||--o{ ATTENDANCE : has
  EVENT  ||--o{ ATTENDANCE : records
  MEMBER ||--o{ CONTRIBUTION : gives
  MEMBER ||--o{ SMS_LOG : receives
  APP_USER { int user_id string username string password_hash }
  DEPARTMENT { int department_id string department_name string leader_name }
  MEMBER { int member_id string first_name string last_name string phone_number int department_id }
  EVENT { int event_id string event_name date event_date string event_type }
  ATTENDANCE { int attendance_id int member_id int event_id enum status }
  CONTRIBUTION { int contribution_id int member_id decimal amount date contribution_date enum contribution_type }
  SMS_LOG { int log_id int member_id string phone enum message_type enum status string gateway_response }
```

## 5. Design document
**Architecture.** Simple page-controller MVC without a framework: each `*.php` page handles requests and queries (controller), `views/*_view.php` render HTML, `includes/` holds shared services. Chosen because the team already knows PHP/MySQL and the scope is small.
**Key decisions.**
1. *Gateway interface* — the SMS provider is hidden behind `SmsGateway`; tests use a fake, demos use `SandboxGateway`, production uses `ArkeselGateway`. Reduces risk R-02 (provider outage / no credit).
2. *Log everything* — `sms_log` gives accountability and lets us debug without re-sending.
3. *Normalise phones in one function* — one place to fix number formats; fully unit-tested.
4. *Secrets via environment variables* (`config.php`) — API key never reaches GitHub.
5. *Database integrity* — foreign keys, `UNIQUE(member_id,event_id)`, `CHECK(amount>0)`; deleting a member cascades attendance/contributions, but keeps SMS history (`SET NULL`).
**Security measures.** bcrypt (`password_hash`), prepared statements (PDO), `htmlspecialchars` on output, CSRF tokens on POST forms added in v2, session ID regeneration at login.
**Known limitations (v1).** Single admin role; some delete links use GET (CSRF-able) — scheduled for Sprint 6; SMS sending is synchronous (large batches should move to a queue).
