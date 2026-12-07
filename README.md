# Campus Event Booking System

COMP3540_02 · Part 3: PHP and MySQL integration · Domain #10: Events and Ticketing Engines

**Group:** Tahmid Hossain Ankur (T00716277) · Tanjim Hasan Sohan (T00705954) · Shikhar Lal (T00723766)

Students browse campus events, pick a numbered seat and book it. Administrators create events, see who is attending and cancel events. The hardest part is that two students must never get the same seat, so booking runs as a database transaction that locks the seat.

## 1. How the application was developed

1. **Part 1, proposal.** We chose the domain, listed the requirements and planned four tables.
2. **Part 2, front end.** We built 15 static HTML pages with one CSS file and a small JavaScript file. Bookings and events were fake and lived in the browser's `localStorage`.
3. **Part 3, back end (this version).**
   - Designed the database first (`sql/schema.sql`), then loaded sample data (`sql/sample_data.sql`).
   - Converted every `.html` page to `.php` and moved the repeated header and footer into `includes/`.
   - Removed the `localStorage` code. Every page now reads and writes MySQL through PDO with prepared statements.
   - Added accounts, sessions and cookies (section 3).
   - Wrote the booking, cancellation and cancel-event logic in `includes/booking.php` as short SERIALIZABLE transactions that lock the event row first, then the seat row, always in that order.
   - Tested by hand and with `tests/race_test.php`.

Rules we followed in every file:

- Every SQL query is a prepared statement. No user input is joined into SQL text.
- Everything printed into a page goes through `e()` (`htmlspecialchars`).
- Every form that changes data is a POST form with a CSRF token.
- Passwords are stored only as `password_hash()` hashes.
- PHP decides every booking. JavaScript only helps the user (refresh seats, confirm prompts).
- Admin pages call `require_admin()`, so the check happens on the server, not in the browser.
- Database errors are written to `logs/app.log`. The visitor sees a short safe message.

## 2. Database structure

Database `campus_events`, 10 InnoDB tables. **Every table has the three required columns:** `id` (unique ID), `created_at` (record date/time) and `created_by` (the `users.id` who created the record).

| # | Table | Purpose | Main columns (besides id, created_at, created_by) | Used by page(s) |
|---|---|---|---|---|
| 1 | `users` | Students and administrators | full_name, email (unique), student_id, department, password_hash, role | register, login, profile, admin |
| 2 | `admin_settings` | Site settings | setting_key (unique), setting_value, description | admin-settings, every page (site name, timeout) |
| 3 | `categories` | Event categories | name (unique) | events, create-event, admin-settings |
| 4 | `venues` | Places and their seat limit | name (unique), max_seats | create-event, event pages, admin-settings |
| 5 | `events` | Events | title, description, category_id, venue_id, starts_at, seat_count, status | index, events, event-details, manage-events, create-event |
| 6 | `event_seats` | Numbered seats per event | event_id, seat_number, current_booking_id | book-event, seats.php |
| 7 | `bookings` | Reservations (cancelled ones stay as history) | reference (unique), user_id, event_id, seat_id, status, cancelled_at | book-event, my-bookings, booking-confirmation, attendees |
| 8 | `password_resets` | One-time reset tokens | user_id, token_hash, expires_at, used_at | reset-password |
| 9 | `contact_messages` | Messages from the Contact page | full_name, email, topic, message, status | contact, admin-messages |
| 10 | `announcements` | Notices on the home page | title, body, is_active | index, admin-announcements |

Relationships (all foreign keys):

- `created_by` in every table points to `users.id`. User 1 is a built-in "System" account that owns the seed data. People who register themselves are their own `created_by`.
- `events` belongs to one `category` and one `venue`.
- `event_seats` belongs to one `event`. `(event_id, seat_number)` is unique, so a seat number appears once per event.
- `bookings` links a `user`, an `event` and an `event_seat`.
- `event_seats.current_booking_id` points to the active booking for that seat and is NULL when the seat is free. When a booking is cancelled the booking row stays and the seat's link is cleared.
- `password_resets.user_id` points to the user. Only a SHA-256 hash of the token is stored.

Indexes: `events (status, starts_at)` for the event list, `bookings (user_id, status)` and `bookings (event_id, status)` for booking lookups.

## 3. Sessions and cookies

- **Session.** `session_start()` runs in `includes/bootstrap.php` on every page. The session id cookie `campus_sid` is `HttpOnly` and `SameSite=Lax` (and `Secure` over HTTPS). It is a browser-session cookie.
- **Login.** `login.php` checks the password with `password_verify()` and calls `session_regenerate_id(true)`. The session stores the user id, name and role. Logout (POST with CSRF token) destroys the session.
- **Idle timeout.** If a user is idle for longer than the `session_timeout_minutes` setting (30 by default, editable in Admin → Settings), they are logged out and told why.
- **Roles.** `require_login()` and `require_admin()` protect pages. Students get a 403 on admin pages. The register page always creates students.
- **Cookie.** `remember_email` (30 days, HttpOnly) stores the email address if "Remember my email" is ticked on the login form, and pre-fills the field next time.

## 4. Structure of the web pages

All pages are in the project root. Each starts with `require 'includes/bootstrap.php'` and uses `includes/header.php` and `includes/footer.php`.

| Page | Who | What it does |
|---|---|---|
| `index.php` | Everyone | Home: announcements, next event, more upcoming events |
| `events.php` | Everyone | Search and filter upcoming events, with seats left |
| `event-details.php?id=` | Everyone | Event information and availability |
| `book-event.php?id=` | Students | Seat picker; confirms the booking |
| `booking-confirmation.php?ref=` | Owner or admin | Booking reference, event and seat |
| `my-bookings.php` | Students | Own bookings; cancel before the event starts |
| `register.php` / `login.php` / `logout.php` | Visitors / users | Account, session and cookie |
| `profile.php` | Logged in | Edit details; change password |
| `reset-password.php` | Everyone | Request a reset link, then set a new password |
| `contact.php` | Everyone | Sends a message into `contact_messages` |
| `about.php` | Everyone | Project information |
| `seats.php?event_id=` | Everyone | JSON seat list used by `assets/app.js` |
| `admin.php` | Admin | Live counts and recent bookings |
| `manage-events.php` | Admin | All events; edit, attendees, cancel event |
| `create-event.php` | Admin | Create an event with numbered seats, or edit one (`?id=`) |
| `attendees.php?id=` | Admin | Attendee list; cancel a booking |
| `admin-announcements.php` | Admin | Publish or hide home page notices |
| `admin-messages.php` | Admin | Read contact messages |
| `admin-settings.php` | Admin | Site settings, categories and venues |

```
campus-event-booking-system/
├── *.php                  the pages listed above
├── includes/
│   ├── bootstrap.php      sessions, cookies, CSRF and helpers
│   ├── db.php             PDO connection and error log
│   ├── booking.php        book, cancel booking, cancel event (transactions)
│   ├── header.php  footer.php  admin_nav.php
├── assets/                styles.css and app.js
├── sql/                   schema.sql and sample_data.sql
├── tests/                 book_once.php and race_test.php
├── config.example.php     copy to config.local.php
└── README.md
```

## 5. Tools, languages, and how to run it

**Languages and tools:** PHP 8 (PDO), MySQL 8 or MariaDB 10.5+, HTML5, CSS3, JavaScript (`fetch`), Git and GitHub. No frameworks and no Composer packages.

**Required:** PHP 8.1 or newer with the `pdo_mysql` extension, and MySQL or MariaDB. XAMPP (Windows) or MAMP (Mac) includes everything.

**Setup**

1. Clone the repository.
2. Create the database. Run both files in this order (phpMyAdmin Import, or the command line):
   ```
   mysql -u root -p < sql/schema.sql
   mysql -u root -p < sql/sample_data.sql
   ```
   `schema.sql` drops and recreates the `campus_events` database, so running it again resets the demo.
3. Copy `config.example.php` to `config.local.php` and enter your MySQL user and password. This file is in `.gitignore`.
4. Start the site.
   - **XAMPP/MAMP:** put the folder in `htdocs` and open `http://localhost/campus-event-booking-system/`.
   - **PHP's built-in server:** run `php -S localhost:8000` inside the project folder and open `http://localhost:8000/`.

**Test accounts** (password for all: `Test1234`)

| Role | Email |
|---|---|
| Administrator | `admin@campus.test` |
| Student | `alex@campus.test`, `jordan@campus.test`, `sam@campus.test` |

**Deploying to a web host:** upload the files to a PHP host with MySQL, import `sql/schema.sql` and `sql/sample_data.sql` with the host's database tool, create `config.local.php` with the host's database details, and make sure the `logs/` folder is writable. For a real deployment use HTTPS and change the sample passwords.

**Password reset note:** there is no mail server, so when the admin setting `demo_show_reset_link` is `1` the reset link is shown on the page. For real use, set it to `0` and send the link by email.

## Testing

Manual checklist (all passed):

| Test | Result |
|---|---|
| Register with a used email | Rejected |
| Student opens an admin page | 403 |
| Visitor opens My Bookings | Sent to login |
| Student books a free seat | Reference shown, seat marked Taken |
| Same student books a second seat for the event | Rejected |
| Book a taken seat, a past event or a cancelled event | Rejected with a clear message |
| Student cancels own booking | Seat is free again |
| Student cancels someone else's booking | Rejected |
| Admin cancels an event | Its active bookings are cancelled and seats freed |
| Admin changes seat count after a booking exists | Refused |
| Any POST without a CSRF token | 403 |
| `<script>` typed into a name or event title | Shown as plain text |
| Password reset link used twice | Second use rejected |
| Idle longer than the timeout | Logged out |

**Race test:** `php tests/race_test.php` starts three PHP processes that all try to book the same seat at once. Expected output: one `OK` line, two `FAIL ... just taken` lines, then `PASS`. Run `sql/schema.sql` and `sql/sample_data.sql` again before each run.
