# Campus Event Booking System

A web application where students browse campus events, book places, cancel bookings and leave reviews, and administrators manage events. It is built with **PHP** and a **MySQL** database and runs on **XAMPP**.

| Part | What was done | Team member |
|---|---|---|
| Part 1 | Project idea, page plan and design | Tahmid |
| Part 2 | 15 responsive pages in HTML, CSS and JavaScript | Tahmid |
| Part 3 | Database, PHP setup, sessions and cookies, student pages | Tanjim |
| Part 3 | Administrator pages, settings, announcements, contact messages | Shikhar |

**Test accounts** (created by the database file):

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@tru.ca` | `Admin@123` |
| Student | `student@mytru.ca` | `Student@123` |

---

## 1. How we developed the application

1. **Design (Part 1).** We planned the pages a student and an administrator need and how they link together.
2. **Front end (Part 2).** We built the pages in HTML with one shared stylesheet (`assets/styles.css`). JavaScript saved demo data in the browser (localStorage) because there was no server yet.
3. **Database (Part 3).** We designed 10 tables and wrote them in one SQL file, `database/campus_events.sql`, together with sample data.
4. **PHP pages (Part 3).** Every `.html` page became a `.php` page. The repeated header and footer moved into `includes/header.php` and `includes/footer.php`. The localStorage code was removed, and the pages now read and write the database using PHP's `mysqli` functions.
5. **Sessions and cookies (Part 3).** Logging in stores the user in `$_SESSION`. Pages that need a login, and the admin pages, check the session first.
6. **Admin pages (Part 3).** The administrator pages were connected to the database: a dashboard with live counts, events (create, edit, delete), categories, venues, announcements, the contact messages inbox and site settings. They share one admin menu (`includes/admin-nav.php`) and start with `includes/admin-only.php`.
7. **Redesign ("Union Riso Press").** The whole site was restyled like a student-union risograph poster, with a light and a dark theme and the new features listed in section 3. The database did not change.
8. **Second redesign ("Wristband").** The poster look was replaced with a cleaner, calmer design built around event wristbands. The site is light and white, each category has its own wristband colour, every "places left" meter is drawn as a wristband with a snap tab, and each booking is shown as a wristband (cut through when cancelled). It uses the self-hosted Figtree typeface and keeps the light and dark themes. No PHP logic or database tables changed.
8. **Testing.** Each page was tested in XAMPP: register, log in, search, book, cancel, review, profile, password reset, admin access and log out.

Every PHP page follows the same simple pattern:

```php
<?php
include 'includes/db.php';                  // start the session + connect to MySQL
include 'includes/login-required.php';      // only on pages that need a login

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // read $_POST, check it, then INSERT or UPDATE with a prepared statement
}

// SELECT the data the page needs

$pageTitle = 'My Bookings';
include 'includes/header.php';
?>
    <main> ... HTML, with PHP printing the rows ... </main>
<?php include 'includes/footer.php'; ?>
```

**Basic security used**

- Passwords are saved with `password_hash()` and checked with `password_verify()`. Plain passwords are never stored.
- Every query that uses form or URL input is a **prepared statement** (`mysqli_prepare` + `mysqli_stmt_bind_param`), which prevents SQL injection.
- Everything printed from the database goes through `htmlspecialchars()`, so typed HTML or scripts are shown as text.
- Students can only see and cancel their own bookings (`WHERE user_id = ?`). Admin pages check `$_SESSION['role']`.

---

## 2. Database structure

**Database name:** `campus_events` (10 tables).

Every table has the three required columns:

| Column | Type | Meaning |
|---|---|---|
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | Unique ID of the record |
| `created_at` | `DATETIME DEFAULT CURRENT_TIMESTAMP` | Date and time the record was created |
| `created_by` | `VARCHAR(150)` | Email of the user who created it, `system` for sample data, or `guest` |

**How the tables are linked**

```
categories ──< events >── venues
                 │
users ──< bookings >── events
users ──< event_reviews >── events
users ──< login_history

admin_settings, announcements, contact_messages   (stand-alone tables)
```

`──<` means "one to many". For example, one user can have many bookings.

### Tables

**1. `users`**: student and administrator accounts (common table)

| Column | Type | Notes |
|---|---|---|
| full_name | VARCHAR(100) | |
| email | VARCHAR(150) | UNIQUE, used to log in |
| password | VARCHAR(255) | hash from `password_hash()` |
| student_id | VARCHAR(20) | empty for admins |
| department | VARCHAR(100) | |
| role | ENUM('student','admin') | default `student` |

**2. `admin_settings`**: site settings (common table)

| Column | Type | Notes |
|---|---|---|
| setting_name | VARCHAR(100) | UNIQUE, e.g. `max_tickets_per_booking` |
| setting_value | VARCHAR(255) | e.g. `4` |

**3. `categories`**: `name` VARCHAR(50), UNIQUE (Academic, Music, Social, Sport)

**4. `venues`**: `name` VARCHAR(100) UNIQUE, `capacity` INT

**5. `events`**

| Column | Type | Notes |
|---|---|---|
| title | VARCHAR(150) | |
| description | TEXT | |
| category_id | INT | FOREIGN KEY → categories.id |
| venue_id | INT | FOREIGN KEY → venues.id |
| event_date | DATE | |
| event_time | TIME | |
| capacity | INT | total places |

**6. `bookings`**

| Column | Type | Notes |
|---|---|---|
| user_id | INT | FOREIGN KEY → users.id |
| event_id | INT | FOREIGN KEY → events.id |
| tickets | TINYINT | places in this booking |
| status | ENUM('Confirmed','Cancelled') | default `Confirmed` |

**7. `event_reviews`**: `event_id` INT (→ events), `user_id` INT (→ users), `rating` TINYINT (1–5), `comment` TEXT

**8. `login_history`**: `user_id` INT (→ users), `ip_address` VARCHAR(45). `created_at` is the login time.

**9. `announcements`**: `title` VARCHAR(150), `message` TEXT

**10. `contact_messages`**: `full_name` VARCHAR(100), `email` VARCHAR(150), `subject` VARCHAR(100), `message` TEXT

Deleting an event or user also deletes its bookings, reviews and logins (`ON DELETE CASCADE`). A category or venue cannot be deleted while an event still uses it.

---

## 3. Structure of the webpages

```
campus-event-booking-system/
├── database/
│   └── campus_events.sql      all 10 tables + sample data
├── includes/
│   ├── db.php                 session_start() + MySQL connection (+ loads helpers.php)
│   ├── helpers.php            small print helpers: e(), category colours, places left, stars, barcode
│   ├── icons.php              SVG icon sprite used by icon('name')
│   ├── header.php             <head>, menu (changes when logged in), theme switch
│   ├── footer.php             footer + the "Are you sure?" dialog
│   ├── event-row.php          one event as a list row (home page)
│   ├── ticket.php             one booking drawn as a ticket with a barcode
│   ├── login-required.php     sends visitors to login.php
│   ├── admin-only.php         sends non-admins to login.php
│   └── admin-nav.php          menu shown on every admin page
├── assets/
│   ├── styles.css             all styling (light + dark theme, print styles for tickets)
│   ├── app.js                 small browser helpers (see "Extra features" below)
│   ├── favicon.svg            browser tab icon
│   └── fonts/                 Figtree variable font (SIL Open Font License), so no internet is needed
└── *.php                      the pages below
```

| Page | What it does | Tables used | Who can open it |
|---|---|---|---|
| `index.php` | Home page: next event as a lanyard pass with a countdown, coming-up list, categories, announcements | events, categories, venues, bookings, announcements | everyone |
| `events.php` | List, search and filter events (category, upcoming/past), places-left bars | events, categories, venues, bookings | everyone |
| `event-details.php` | One event, places left, your places, average rating, star review form | events, bookings, event_reviews, users | everyone (review: logged in) |
| `event-ics.php` | Downloads the event as a calendar file (.ics) | events, venues | everyone |
| `book-event.php` | Book 1 to N places (N from admin settings) | events, bookings, admin_settings | logged in |
| `booking-confirmation.php` | Printable ticket with a barcode for a booking | bookings, events, categories, venues | logged in (own bookings) |
| `my-bookings.php` | Your bookings as tickets, in Upcoming / Past / Cancelled tabs; cancel | bookings, events, categories, venues | logged in |
| `register.php` | Create a student account | users | everyone |
| `login.php` | Log in; records the login; remember-email cookie | users, login_history | everyone |
| `logout.php` | Ends the session | none | everyone |
| `profile.php` | Edit your details; booking and review counts; your last 5 logins | users, login_history, bookings, event_reviews | logged in |
| `reset-password.php` | New password after confirming email and student ID | users | everyone |
| `about.php` | About the project | none | everyone |
| `contact.php` | Contact form | contact_messages | everyone |
| `admin.php` | Dashboard: counts, how full each upcoming event is, places by category, recent bookings and logins | users, events, categories, bookings, contact_messages, login_history | admin |
| `manage-events.php` | List, edit and delete events | events, categories, venues, bookings | admin |
| `create-event.php` | Add an event | events, categories, venues | admin |
| `edit-event.php` | Change an event | events, categories, venues | admin |
| `manage-categories.php` | List, add and delete categories | categories, events | admin |
| `manage-venues.php` | List, add and delete venues | venues, events | admin |
| `admin-announcements.php` | List, add and delete announcements (latest 3 shown on the home page) | announcements | admin |
| `admin-messages.php` | Read and delete contact messages | contact_messages | admin |
| `admin-settings.php` | Change and add site settings | admin_settings | admin |

_The administrator pages (and the contact form and home-page announcements) were built by Shikhar._

### Extra features (added in the redesign)

- **One wristband colour per category.** Academic is violet, Music orange, Social teal and Sport green; new categories get pink, sky blue or amber (`categoryInk()` in `includes/helpers.php`, used as the CSS class `band-<colour>`).
- **Places-left bars** on events, event details and the admin pages, with "Only N left" and "Fully booked" states.
- **Live search and category chips** on the events page and an instant filter on Manage events. Without JavaScript the same filters work through the address bar (`events.php?category=2&show=upcoming`).
- **Countdown** to the next event on the home page.
- **Tickets with a barcode.** Each booking is shown as a ticket with a Code 128 barcode of its reference (drawn in PHP as SVG), a print button and a print stylesheet. Cancelled tickets get a VOID stamp.
- **Add to calendar.** `event-ics.php` sends an `.ics` file for any upcoming event.
- **Star rating input** and average rating on event details.
- **Booking page** with + / − buttons and a live summary box.
- **Show/hide password** and a **password strength meter** on register and reset.
- **Light and dark theme** (follows the computer's setting; the moon/sun button saves your choice in `localStorage`).
- **Confirmation dialog** (`<dialog>`) before cancelling or deleting.
- **Mobile menu** and layouts for phones.

All of these are extras on top of the PHP pages: every form still works with JavaScript turned off.

### Sessions and cookies

- **Session.** `session_start()` runs on every page (in `includes/db.php`). After login, `$_SESSION` holds `user_id`, `user_name`, `user_email` and `role`. PHP keeps the session ID in the `PHPSESSID` cookie, which is set to `HttpOnly` so JavaScript cannot read it. `logout.php` destroys the session.
- **Cookie.** "Remember my email" on the login page saves a `remember_email` cookie for 30 days. Next time, the email box is filled in automatically. Unticking the box deletes the cookie.

---

## 4. Tools and languages used

| Tool / language | Used for |
|---|---|
| HTML5 | page structure |
| CSS3 | layout, colours, light/dark theme, print and mobile design (`assets/styles.css`) |
| JavaScript | small helpers in the browser (`assets/app.js`) |
| SVG | icons (`includes/icons.php`) and ticket barcodes |
| Figtree font | self-hosted in `assets/fonts/` (SIL Open Font License, licence text in `Figtree-OFL.txt`) |
| PHP 8 | server-side pages, forms, sessions and cookies |
| MySQL / MariaDB + SQL | the database |
| XAMPP | runs Apache (web server), PHP and MySQL on our computers |
| phpMyAdmin | importing and viewing the database |
| Visual Studio Code | writing code |
| Git and GitHub | version control and teamwork |

---

## 5. Required tools and how to deploy

**You need:** [XAMPP](https://www.apachefriends.org/) with PHP 8 (it includes Apache, MySQL and phpMyAdmin) and a web browser.

1. **Get the code.** Put the project folder inside XAMPP's `htdocs` folder:
   - Windows: `C:\xampp\htdocs\campus-event-booking-system`
   - macOS: `/Applications/XAMPP/htdocs/campus-event-booking-system`

   ```
   git clone https://github.com/tahmidankur/campus-event-booking-system.git
   ```
2. **Start the servers.** Open the XAMPP Control Panel (macOS: XAMPP → *Manage Servers*) and start **Apache** and **MySQL**.
3. **Create the database.** Open http://localhost/phpmyadmin, click **Import**, choose `database/campus_events.sql` and click **Import** (or **Go**). This creates the `campus_events` database with all 10 tables and the sample data. Importing again resets the data.
4. **Open the website** at http://localhost/campus-event-booking-system/
5. **Log in** with one of the test accounts at the top of this file.

**Database password.** XAMPP's MySQL user is `root` with no password by default. If yours is different, change `$username` and `$password` in `includes/db.php`.

**Notes**
- XAMPP cannot send emails, so the password reset page asks for the email *and* student ID instead of emailing a link.
- The sample events are created relative to the day you import the database (1 to 7 weeks ahead), so they can always be booked. Only events on or after today's date can be booked.
