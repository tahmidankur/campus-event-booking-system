-- Sample data for the demo. Run after schema.sql. All test accounts use the password: Test1234
USE campus_events;

-- users (id 1 is the System account that owns seed data; it cannot log in in practice)
INSERT INTO users (id, full_name, email, student_id, department, password_hash, role, created_by) VALUES
 (1, 'System',        'system@campus.test', NULL,       NULL,               '!', 'admin', 1),
 (2, 'Campus Admin',  'admin@campus.test',  NULL,       'Student Services', '$2y$10$UIixS9sZjOIh2O5X3JPzye63PSVProBztrWQlNCcHL72PZvPgMkza', 'admin', 1),
 (3, 'Alex Morgan',   'alex@campus.test',   '20261024', 'Computer Science', '$2y$10$UIixS9sZjOIh2O5X3JPzye63PSVProBztrWQlNCcHL72PZvPgMkza', 'student', 3),
 (4, 'Jordan Lee',    'jordan@campus.test', '20261025', 'Business',         '$2y$10$UIixS9sZjOIh2O5X3JPzye63PSVProBztrWQlNCcHL72PZvPgMkza', 'student', 4),
 (5, 'Sam Rivera',    'sam@campus.test',    '20261026', 'Engineering',      '$2y$10$UIixS9sZjOIh2O5X3JPzye63PSVProBztrWQlNCcHL72PZvPgMkza', 'student', 5);

INSERT INTO admin_settings (setting_key, setting_value, description, created_by) VALUES
 ('site_name',               'Campus Events', 'Name shown in the page header',               2),
 ('session_timeout_minutes', '30',            'Log users out after this many idle minutes',  2),
 ('reset_token_minutes',     '30',            'How long a password reset link stays valid',  2),
 ('max_events_on_home',      '3',             'Upcoming events shown on the home page',      2),
 ('demo_show_reset_link',    '1',             '1 = show the reset link on screen (no email server in the demo)', 2);

INSERT INTO categories (name, created_by) VALUES ('Academic',2),('Music',2),('Social',2),('Sport',2);
INSERT INTO venues (name, max_seats, created_by) VALUES
 ('Main Auditorium', 60, 2), ('Student Union Hall', 40, 2), ('Student Centre', 30, 2);

-- dates are relative to the day the script runs, so the demo always has upcoming events
INSERT INTO events (title, description, category_id, venue_id, starts_at, seat_count, status, created_by) VALUES
 ('Campus Innovation Summit', 'Meet student innovators, explore research demonstrations, and join a discussion on building useful technology. Doors open 30 minutes before the session.', 1, 1, DATE_ADD(CURDATE(), INTERVAL '4 10:00' DAY_MINUTE), 40, 'open', 2),
 ('Live Music Session', 'Enjoy an evening of acoustic sets and performances by campus musicians. Bring your student ID and arrive 15 minutes before the show.', 2, 2, DATE_ADD(CURDATE(), INTERVAL '11 18:00' DAY_MINUTE), 30, 'open', 2),
 ('Campus Social', 'Meet other students through board games, conversation, and club introductions. All departments and year groups are welcome.', 3, 3, DATE_ADD(CURDATE(), INTERVAL '15 16:00' DAY_MINUTE), 24, 'open', 2),
 ('Intro to Web Development Workshop', 'A hands-on beginner workshop covering HTML, CSS and a first PHP page. Bring a laptop.', 1, 3, DATE_ADD(CURDATE(), INTERVAL '20 13:00' DAY_MINUTE), 20, 'open', 2),
 ('Winter Welcome Mixer', 'A relaxed meet-up for new students at the start of the term.', 3, 2, DATE_SUB(CURDATE(), INTERVAL '3 14:00' DAY_MINUTE), 20, 'open', 2);

-- numbered seats 1..seat_count for every event (digits table gives numbers 1..100)
INSERT INTO event_seats (event_id, seat_number, created_by)
SELECT e.id, n.n, 2
FROM events e
JOIN (SELECT a.d + b.d * 10 + 1 AS n
      FROM (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) a,
           (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) b) n
  ON n.n <= e.seat_count;

-- two sample bookings (Alex has seat 5 at the Summit, Jordan has seat 6)
INSERT INTO bookings (reference, user_id, event_id, seat_id, created_by)
SELECT 'A1B2C3D4', 3, 1, id, 3 FROM event_seats WHERE event_id = 1 AND seat_number = 5;
INSERT INTO bookings (reference, user_id, event_id, seat_id, created_by)
SELECT 'E5F6A7B8', 4, 1, id, 4 FROM event_seats WHERE event_id = 1 AND seat_number = 6;
UPDATE event_seats s JOIN bookings b ON b.seat_id = s.id SET s.current_booking_id = b.id;

INSERT INTO announcements (title, body, created_by) VALUES
 ('Welcome to Campus Events', 'Browse upcoming events, pick a seat and manage your bookings in one place.', 2),
 ('Winter term events are open', 'Seats are limited, so book early. You can cancel any time before an event starts.', 2);

INSERT INTO contact_messages (full_name, email, topic, message, created_by) VALUES
 ('Jordan Lee', 'jordan@campus.test', 'Accessibility request', 'Is the Main Auditorium step-free?', 4);
