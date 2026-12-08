


CREATE DATABASE IF NOT EXISTS NUBS_church_db;
USE NUBS_church_db;


CREATE TABLE department (
    department_id   INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(40) NOT NULL UNIQUE,
    leader_name     VARCHAR(50) NOT NULL
);


CREATE TABLE member (
    member_id      INT AUTO_INCREMENT PRIMARY KEY,
    first_name     VARCHAR(30) NOT NULL,
    last_name      VARCHAR(30) NOT NULL,
    gender         ENUM('M', 'F') NOT NULL,
    date_of_birth  DATE NOT NULL,
    phone_number   VARCHAR(15),
    address        VARCHAR(100),
    join_date      DATE NOT NULL DEFAULT (CURRENT_DATE),
    department_id  INT,
    CONSTRAINT fk_member_department
        FOREIGN KEY (department_id) REFERENCES department(department_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);


CREATE TABLE event (
    event_id    INT AUTO_INCREMENT PRIMARY KEY,
    event_name  VARCHAR(50) NOT NULL,
    event_date  DATE NOT NULL,
    event_type  VARCHAR(30) NOT NULL
);


CREATE TABLE attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id     INT NOT NULL,
    event_id      INT NOT NULL,
    status        ENUM('Present', 'Absent') NOT NULL DEFAULT 'Present',
    CONSTRAINT fk_attendance_member
        FOREIGN KEY (member_id) REFERENCES member(member_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_attendance_event
        FOREIGN KEY (event_id) REFERENCES event(event_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT uq_member_event UNIQUE (member_id, event_id) 
);


CREATE TABLE contribution (
    contribution_id   INT AUTO_INCREMENT PRIMARY KEY,
    member_id         INT NOT NULL,
    amount            DECIMAL(10,2) NOT NULL CHECK (amount > 0),
    contribution_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    contribution_type ENUM('Tithe', 'Offering', 'Pledge') NOT NULL,
    CONSTRAINT fk_contribution_member
        FOREIGN KEY (member_id) REFERENCES member(member_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);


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


INSERT INTO department (department_name, leader_name) VALUES
('Choir', 'Kojo Mensah'),
('Ushering', 'Akosua Frimpong'),
('Youth Ministry', 'Yaw Owusu'),
('Media Team', 'Kofi Antwi'),
('Welfare', 'Abena Boateng');


INSERT INTO member (first_name, last_name, gender, date_of_birth, phone_number, address, join_date, department_id) VALUES
('Kwabena', 'Asante',        'M', '1998-03-14', '0244123456', 'Ayigya, Kumasi',       '2020-01-10', 1),
('Akosua',  'Frimpong',      'F', '2000-07-22', '0208765432', 'Ayeduase, Kumasi',      '2021-05-15', 2), 
('Yaw',     'Owusu',         'M', '1995-11-02', '0554987612', 'Bomso, Kumasi',         '2019-08-01', 3), 
('Efua',    'Darko',         'F', '1999-01-30', '0277654321', 'Kentinkrono, Kumasi',   '2022-02-20', 3),
('Kojo',    'Mensah',        'M', '1993-06-18', '0244556677', 'Ahodwo, Kumasi',        '2018-11-05', 1),
('Abena',   'Boateng',       'F', '2001-09-09', '0209988776', 'Asokwa, Kumasi',        '2023-03-12', 5), 
('Kwame',   'Agyei',         'M', '1997-04-25', '0554332211', 'Santasi, Kumasi',       '2020-07-19', 5),
('Adwoa',   'Sarpong',       'F', '2002-12-05', '0277112233', 'Nhyiaeso, Kumasi',      '2023-09-01', 2),
('Kofi',    'Antwi',         'M', '1996-02-17', '0244998877', 'Adum, Kumasi',          '2019-04-22', 4), 
('Ama',     'Serwaa',        'F', '2000-10-11', '0208112244', 'Suame, Kumasi',         '2021-06-30', 4),
('Kwesi',   'Appiah',        'M', '1994-08-08', '0554667788', 'Tafo, Kumasi',          '2017-12-14', 1),
('Akua',    'Owusu-Ansah',   'F', '1998-05-27', '0277334455', 'Danyame, Kumasi',       '2020-10-03', 2),
('Yaw',     'Boadi',         'M', '2001-01-19', '0244221199', 'Atonsu, Kumasi',        '2022-08-17', 3),
('Afia',    'Nyarko',        'F', '1997-07-03', '0209556633', 'Krofrom, Kumasi',       '2019-02-25', NULL),
('Kwadwo',  'Osei',          'M', '1995-09-14', '0554778899', 'Asafo, Kumasi',         '2018-05-09', 5),
('Abena',   'Yeboah',        'F', '2003-03-21', '0277889900', 'Bantama, Kumasi',       '2024-01-15', 1),
('Kwabena', 'Gyasi',         'M', '1999-12-30', '0244665522', 'Manhyia, Kumasi',       '2021-03-08', 4),
('Esi',     'Amponsah',      'F', '1996-06-06', '0208443311', 'Oforikrom, Kumasi',     '2019-11-27', 2),
('Kwame',   'Danso',         'M', '2000-04-09', '0554112288', 'Pankrono, Kumasi',      '2022-04-14', NULL),
('Akosua',  'Baah',          'F', '1998-11-23', '0277991122', 'Kwadaso, Kumasi',       '2020-09-06', 3);



INSERT INTO event (event_name, event_date, event_type) VALUES
('Sunday Worship Service',  '2026-07-05', 'Service'),
('Midweek Bible Study',     '2026-07-08', 'Bible Study'),
('Sunday Worship Service',  '2026-07-12', 'Service'),
('Youth Crusade',           '2026-07-15', 'Crusade'),
('Choir Rehearsal',         '2026-07-10', 'Rehearsal'),
('Sunday Worship Service',  '2026-07-19', 'Service');


INSERT INTO attendance (member_id, event_id, status) VALUES
(1, 1, 'Present'), (2, 1, 'Present'), (3, 1, 'Absent'),  (4, 1, 'Present'),
(5, 1, 'Present'), (6, 1, 'Present'), (7, 1, 'Absent'),  (8, 1, 'Present'),
(1, 3, 'Present'), (2, 3, 'Present'), (5, 3, 'Present'), (9, 3, 'Present'),
(10, 3, 'Absent'), (11, 3, 'Present'),
(3, 4, 'Present'), (4, 4, 'Present'), (12, 4, 'Present'), (13, 4, 'Present'), (20, 4, 'Absent'),
(5, 5, 'Present'), (1, 5, 'Present'), (16, 5, 'Present'),
(1, 6, 'Present'), (6, 6, 'Present'), (9, 6, 'Present'), (14, 6, 'Absent'), (18, 6, 'Present');



INSERT INTO contribution (member_id, amount, contribution_date, contribution_type) VALUES
(1,  50.00,  '2026-07-05', 'Tithe'),
(2,  20.00,  '2026-07-05', 'Offering'),
(3,  100.00, '2026-07-05', 'Pledge'),
(4,  30.00,  '2026-07-05', 'Offering'),
(5,  75.00,  '2026-06-28', 'Tithe'),
(6,  15.00,  '2026-06-28', 'Offering'),
(7,  200.00, '2026-06-21', 'Pledge'),
(8,  40.00,  '2026-06-21', 'Tithe'),
(9,  60.00,  '2026-07-12', 'Tithe'),
(10, 25.00,  '2026-07-12', 'Offering'),
(11, 90.00,  '2026-07-12', 'Pledge'),
(12, 35.00,  '2026-07-19', 'Offering'),
(16, 55.00,  '2026-07-19', 'Tithe'),
(18, 45.00,  '2026-07-19', 'Offering'),
(20, 120.00, '2026-07-19', 'Pledge');




-- Default admin. LOG IN, THEN CHANGE THIS PASSWORD (see README). Username: Groupone  Password: NUBS@2026
INSERT INTO app_user (username, password_hash) VALUES ('Groupone', '$2y$10$ATY2XFJj4mMCJIwHcYy54OBvvnfZQX6pBREUCCzK392iXCZQ0Wypu');
