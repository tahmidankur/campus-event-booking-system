-- Campus Event Booking System: database schema (MySQL 8 / MariaDB 10.5+)
-- Every table has the three required columns:
--   id          unique ID
--   created_at  record date/time
--   created_by  the user who created the record (users.id)
-- WARNING: this script drops and recreates the whole database.

DROP DATABASE IF EXISTS campus_events;
CREATE DATABASE campus_events CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_events;

-- 1. users: students and administrators (users.id = 1 is the built-in System account)
CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(100) NOT NULL,
  email         VARCHAR(255) NOT NULL UNIQUE,
  student_id    VARCHAR(20)  NULL,
  department    VARCHAR(100) NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by    INT UNSIGNED NOT NULL,
  FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- 2. admin_settings: site-wide settings edited by administrators
CREATE TABLE admin_settings (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  setting_key   VARCHAR(60)  NOT NULL UNIQUE,
  setting_value VARCHAR(255) NOT NULL,
  description   VARCHAR(255) NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by    INT UNSIGNED NOT NULL,
  FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- 3. categories: event categories (Academic, Music, ...)
CREATE TABLE categories (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(60) NOT NULL UNIQUE,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  INT UNSIGNED NOT NULL,
  FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- 4. venues: places where events are held
CREATE TABLE venues (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL UNIQUE,
  max_seats   SMALLINT UNSIGNED NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  INT UNSIGNED NOT NULL,
  FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- 5. events
CREATE TABLE events (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  venue_id    INT UNSIGNED NOT NULL,
  starts_at   DATETIME NOT NULL,
  seat_count  SMALLINT UNSIGNED NOT NULL,
  status      ENUM('open','cancelled') NOT NULL DEFAULT 'open',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  INT UNSIGNED NOT NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (venue_id)    REFERENCES venues(id),
  FOREIGN KEY (created_by)  REFERENCES users(id),
  INDEX idx_events_listing (status, starts_at)
) ENGINE=InnoDB;

-- 6. event_seats: numbered seats for each event; current_booking_id is NULL when the seat is free
CREATE TABLE event_seats (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  event_id           INT UNSIGNED NOT NULL,
  seat_number        SMALLINT UNSIGNED NOT NULL,
  current_booking_id INT UNSIGNED NULL,
  created_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by         INT UNSIGNED NOT NULL,
  FOREIGN KEY (event_id)   REFERENCES events(id),
  FOREIGN KEY (created_by) REFERENCES users(id),
  UNIQUE KEY uq_event_seat (event_id, seat_number)
) ENGINE=InnoDB;

-- 7. bookings: cancelled bookings stay as history
CREATE TABLE bookings (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  reference    CHAR(8) NOT NULL UNIQUE,
  user_id      INT UNSIGNED NOT NULL,
  event_id     INT UNSIGNED NOT NULL,
  seat_id      INT UNSIGNED NOT NULL,
  status       ENUM('active','cancelled') NOT NULL DEFAULT 'active',
  cancelled_at DATETIME NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by   INT UNSIGNED NOT NULL,
  FOREIGN KEY (user_id)    REFERENCES users(id),
  FOREIGN KEY (event_id)   REFERENCES events(id),
  FOREIGN KEY (seat_id)    REFERENCES event_seats(id),
  FOREIGN KEY (created_by) REFERENCES users(id),
  INDEX idx_bookings_user  (user_id, status),
  INDEX idx_bookings_event (event_id, status)
) ENGINE=InnoDB;

-- event_seats and bookings point at each other, so this key is added last
ALTER TABLE event_seats
  ADD CONSTRAINT fk_seat_booking FOREIGN KEY (current_booking_id) REFERENCES bookings(id);

-- 8. password_resets: one-time reset tokens (only a hash of the token is stored)
CREATE TABLE password_resets (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  token_hash  CHAR(64) NOT NULL UNIQUE,
  expires_at  DATETIME NOT NULL,
  used_at     DATETIME NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  INT UNSIGNED NOT NULL,
  FOREIGN KEY (user_id)    REFERENCES users(id),
  FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- 9. contact_messages: messages sent from the Contact page
CREATE TABLE contact_messages (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  full_name   VARCHAR(100) NOT NULL,
  email       VARCHAR(255) NOT NULL,
  topic       VARCHAR(60)  NOT NULL,
  message     TEXT NOT NULL,
  status      ENUM('new','read') NOT NULL DEFAULT 'new',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  INT UNSIGNED NOT NULL,
  FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- 10. announcements: notices shown on the home page
CREATE TABLE announcements (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  body        VARCHAR(500) NOT NULL,
  is_active   TINYINT(1) NOT NULL DEFAULT 1,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  INT UNSIGNED NOT NULL,
  FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;
