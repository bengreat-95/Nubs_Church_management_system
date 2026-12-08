2-- Run ONLY if you already imported the original schema. Adds login users + SMS log.
USE NUBS_church_db;

-- Staff accounts (passwords are bcrypt hashes, never plain text)
CREATE TABLE app_user (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(30) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Audit trail of every SMS the system tried to send
CREATE TABLE sms_log (
    log_id           INT AUTO_INCREMENT PRIMARY KEY,
    member_id        INT NULL,
    phone            VARCHAR(20) NOT NULL,
    message_type     ENUM('reminder', 'absence', 'receipt') NOT NULL,
    message          VARCHAR(500) NOT NULL,
    status           ENUM('sent', 'failed', 'invalid_number') NOT NULL,
    gateway_response VARCHAR(255),
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sms_member FOREIGN KEY (member_id) REFERENCES member(member_id) ON DELETE SET NULL
);


-- Default admin. LOG IN, THEN CHANGE THIS PASSWORD (see README). Username: Groupone  Password: NUBS@2026
INSERT INTO app_user (username, password_hash) VALUES ('Groupone', '$2y$10$ATY2XFJj4mMCJIwHcYy54OBvvnfZQX6pBREUCCzK392iXCZQ0Wypu');
