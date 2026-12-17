-- =============================================================
-- Campus Event Booking System - Part 3 database
-- Import this file in phpMyAdmin (Import tab) or run:
--   mysql -u root < database/campus_events.sql
--
-- Every table has the three required columns:
--   id          unique ID (AUTO_INCREMENT primary key)
--   created_at  date/time the record was created
--   created_by  who created the record (an email, 'system' or 'guest')
--
-- Importing again resets the database to this sample data.
-- =============================================================

-- Create the database only if it is missing; utf8mb4 stores all characters.
CREATE DATABASE IF NOT EXISTS campus_events
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
-- All the statements below work inside this database.
USE campus_events;

-- Remove old tables first (child tables before parent tables).
DROP TABLE IF EXISTS login_history;
DROP TABLE IF EXISTS event_reviews;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS venues;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS admin_settings;
DROP TABLE IF EXISTS users;


-- 1. users: student and administrator accounts (common table)
CREATE TABLE users (
  -- Account details
  id          INT AUTO_INCREMENT PRIMARY KEY,
  full_name   VARCHAR(100) NOT NULL,
  -- UNIQUE: two accounts cannot share an email, which is used to log in.
  email       VARCHAR(150) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL,          -- password_hash() result, never plain text
  student_id  VARCHAR(20),
  department  VARCHAR(100),
  -- Decides whether the administrator pages can be opened.
  role        ENUM('student', 'admin') NOT NULL DEFAULT 'student',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  VARCHAR(150) NOT NULL
);

-- 2. admin_settings: site settings an administrator can change (common table)
CREATE TABLE admin_settings (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  -- Settings are stored as name and value pairs.
  setting_name   VARCHAR(100) NOT NULL UNIQUE,
  setting_value  VARCHAR(255) NOT NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by     VARCHAR(150) NOT NULL
);

-- 3. categories: event types such as Academic or Music
CREATE TABLE categories (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(50) NOT NULL UNIQUE,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  VARCHAR(150) NOT NULL
);

-- 4. venues: places on campus where events are held
CREATE TABLE venues (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL UNIQUE,
  capacity    INT NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  VARCHAR(150) NOT NULL
);

-- 5. events: the campus events students can book
-- NOT NULL in the tables means a value is required.
CREATE TABLE events (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(150) NOT NULL,
  description  TEXT NOT NULL,
  -- Ids that point to the categories and venues tables.
  category_id  INT NOT NULL,
  venue_id     INT NOT NULL,
  event_date   DATE NOT NULL,
  event_time   TIME NOT NULL,
  capacity     INT NOT NULL,                   -- total places available
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by   VARCHAR(150) NOT NULL,
  -- Foreign keys: the category and venue must exist.
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (venue_id)    REFERENCES venues(id)
);

-- 6. bookings: places a student has reserved for an event
CREATE TABLE bookings (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  -- Who booked, and for which event.
  user_id     INT NOT NULL,
  event_id    INT NOT NULL,
  tickets     TINYINT NOT NULL,                -- number of places (1 to the admin limit)
  -- Cancelled bookings are kept and no longer count towards capacity.
  status      ENUM('Confirmed', 'Cancelled') NOT NULL DEFAULT 'Confirmed',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  VARCHAR(150) NOT NULL,
  -- ON DELETE CASCADE: deleting a user or event also removes its bookings.
  FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
  -- Reviews are removed together with their event or author.
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- 7. event_reviews: star ratings and comments students leave on events
CREATE TABLE event_reviews (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  event_id    INT NOT NULL,
  user_id     INT NOT NULL,
  rating      TINYINT NOT NULL,                -- 1 to 5
  comment     TEXT NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  VARCHAR(150) NOT NULL,
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE
);

-- 8. login_history: one row each time someone logs in
CREATE TABLE login_history (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  -- 45 characters is long enough for an IPv6 address.
  ip_address  VARCHAR(45) NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,   -- the login time
  created_by  VARCHAR(150) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 9. announcements: news posted by administrators
CREATE TABLE announcements (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  message     TEXT NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  VARCHAR(150) NOT NULL
);

-- 10. contact_messages: questions sent through the contact form
CREATE TABLE contact_messages (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  full_name   VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  subject     VARCHAR(100) NOT NULL,
  message     TEXT NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  VARCHAR(150) NOT NULL
);


-- =============================================================
-- Sample data
-- Test accounts:
--   admin@campus.edu        password: Admin@123    (administrator)
--   alex.morgan@campus.edu  password: Student@123  (student)
-- =============================================================

-- Users: ids 1 (admin) and 2 (student). Passwords are stored as hashes.
INSERT INTO users (full_name, email, password, student_id, department, role, created_by) VALUES
('Site Administrator', 'admin@campus.edu',
 '$2y$10$BLvFQbWQckAxBZeIhxe2w.EBRE0ToOJ35IWgkUX7sl8haK6c1vTze', NULL, 'Student Services', 'admin', 'system'),
('Alex Morgan', 'alex.morgan@campus.edu',
 '$2y$10$84TgIZN1L0PWizIztUUqTem0r3ulg8sE.O5ge13DdDSTxspIeMHiK', '20261024', 'Computer Science', 'student', 'system');

-- Settings; book-event.php reads max_tickets_per_booking.
INSERT INTO admin_settings (setting_name, setting_value, created_by) VALUES
('site_name', 'Campus Events', 'system'),
('max_tickets_per_booking', '4', 'system'),
('contact_email', 'events@campus.edu', 'system');

-- Categories get ids 1 to 4 in this order.
INSERT INTO categories (name, created_by) VALUES
('Academic', 'system'),
('Music', 'system'),
('Social', 'system'),
('Sport', 'system');

-- Venues get ids 1 to 4 in this order.
INSERT INTO venues (name, capacity, created_by) VALUES
('Main Auditorium', 300, 'system'),
('Student Union Hall', 150, 'system'),
('Student Centre', 100, 'system'),
('Sports Complex', 500, 'system');

-- Events: the two numbers before the date are category_id and venue_id.
INSERT INTO events (title, description, category_id, venue_id, event_date, event_time, capacity, created_by) VALUES
('Campus Innovation Summit',
 'Meet student innovators, explore research demonstrations, and join a discussion on building useful technology. Doors open 30 minutes before the session.',
 1, 1, '2026-12-14', '10:00:00', 200, 'admin@campus.edu'),
('Live Music Session',
 'Enjoy an evening of acoustic sets and performances by campus musicians. Bring your student ID and arrive 15 minutes before the show.',
 2, 2, '2026-12-11', '18:00:00', 120, 'admin@campus.edu'),
('Campus Social',
 'Meet other students through board games, conversation, and club introductions. All departments and year groups are welcome.',
 3, 3, '2026-12-15', '16:00:00', 80, 'admin@campus.edu'),
('Winter Sports Day',
 'Try football, badminton, and relay races with teams from every department. Sports clothing and water bottles recommended.',
 4, 4, '2027-01-16', '09:00:00', 300, 'admin@campus.edu'),
('Careers and Internships Fair',
 'Talk to employers offering internships and graduate roles. Bring a few copies of your CV.',
 1, 1, '2027-01-22', '11:00:00', 250, 'admin@campus.edu');

-- Two bookings for the test student (user 2).
INSERT INTO bookings (user_id, event_id, tickets, status, created_by) VALUES
(2, 2, 2, 'Confirmed', 'alex.morgan@campus.edu'),
(2, 1, 1, 'Confirmed', 'alex.morgan@campus.edu');

-- One review. Two single quotes ('') write one apostrophe inside text.
INSERT INTO event_reviews (event_id, user_id, rating, comment, created_by) VALUES
(2, 2, 5, 'Looking forward to it - last year''s session was brilliant.', 'alex.morgan@campus.edu');

-- Example logins from this computer (127.0.0.1).
INSERT INTO login_history (user_id, ip_address, created_by) VALUES
(1, '127.0.0.1', 'admin@campus.edu'),
(2, '127.0.0.1', 'alex.morgan@campus.edu');

-- Sample news items.
INSERT INTO announcements (title, message, created_by) VALUES
('Welcome to Campus Events', 'Create an account to book your place at upcoming campus events.', 'admin@campus.edu'),
('Winter Sports Day', 'Registration for Winter Sports Day is now open. Places are limited.', 'admin@campus.edu');

-- Sample message from a visitor who was not logged in.
INSERT INTO contact_messages (full_name, email, subject, message, created_by) VALUES
('Jordan Lee', 'jordan.lee@campus.edu', 'Event information', 'Is the Live Music Session suitable for first-year students?', 'guest');
