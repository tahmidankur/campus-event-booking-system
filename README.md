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
| Administrator | `admin@campus.edu` | `Admin@123` |
| Student | `alex.morgan@campus.edu` | `Student@123` |

---

## 1. How we developed the application

1. **Design (Part 1).** We planned the pages a student and an administrator need and how they link together.
2. **Front end (Part 2).** We built the pages in HTML with one shared stylesheet (`assets/styles.css`). JavaScript saved demo data in the browser (localStorage) because there was no server yet.
3. **Database (Part 3).** We designed 10 tables and wrote them in one SQL file, `database/campus_events.sql`, together with sample data.
4. **PHP pages (Part 3).** Every `.html` page became a `.php` page. The repeated header and footer moved into `includes/header.php` and `includes/footer.php`. The localStorage code was removed, and the pages now read and write the database using PHP's `mysqli` functions.
5. **Sessions and cookies (Part 3).** Logging in stores the user in `$_SESSION`. Pages that need a login, and the admin pages, check the session first.
6. **Admin pages (Part 3).** The administrator pages were connected to the database: a dashboard with live counts, events (create, edit, delete), categories, venues, announcements, the contact messages inbox and site settings. They share one admin menu (`includes/admin-nav.php`) and start with `includes/admin-only.php`.
7. **Testing.** Each page was tested in XAMPP: register, log in, search, book, cancel, review, profile, password reset, admin access and log out.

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
│   ├── db.php                 session_start() + MySQL connection
│   ├── header.php             <head> and menu (changes when logged in)
│   ├── footer.php             footer
│   ├── login-required.php     sends visitors to login.php
│   ├── admin-only.php         sends non-admins to login.php
│   └── admin-nav.php          menu shown on every admin page
├── assets/
│   ├── styles.css             all styling
│   └── app.js                 "Are you sure?" and password-match checks
└── *.php                      the pages below
```

| Page | What it does | Tables used | Who can open it |
|---|---|---|---|
| `index.php` | Home page with the next upcoming event | events, categories, venues | everyone |
| `events.php` | List and search events (title, category, venue) | events, categories, venues | everyone |
| `event-details.php` | One event, places left, reviews, review form | events, bookings, event_reviews, users | everyone (review: logged in) |
| `book-event.php` | Book 1 to N places (N from admin settings) | events, bookings, admin_settings | logged in |
| `booking-confirmation.php` | Summary of a new booking | bookings, events, venues | logged in (own bookings) |
| `my-bookings.php` | List and cancel your bookings | bookings, events, venues | logged in |
| `register.php` | Create a student account | users | everyone |
| `login.php` | Log in; records the login; remember-email cookie | users, login_history | everyone |
| `logout.php` | Ends the session | none | everyone |
| `profile.php` | Edit your details; see your last 5 logins | users, login_history | logged in |
| `reset-password.php` | New password after confirming email and student ID | users | everyone |
| `about.php` | About the project | none | everyone |
| `contact.php` | Contact form | contact_messages | everyone |
| `admin.php` | Dashboard: counts, recent bookings, recent logins | users, events, bookings, login_history | admin |
| `manage-events.php` | List, edit and delete events | events, categories, venues, bookings | admin |
| `create-event.php` | Add an event | events, categories, venues | admin |
| `edit-event.php` | Change an event | events, categories, venues | admin |
| `manage-categories.php` | List, add and delete categories | categories, events | admin |
| `manage-venues.php` | List, add and delete venues | venues, events | admin |
| `admin-announcements.php` | List, add and delete announcements (latest 3 shown on the home page) | announcements | admin |
| `admin-messages.php` | Read and delete contact messages | contact_messages | admin |
| `admin-settings.php` | Change and add site settings | admin_settings | admin |

_The administrator pages (and the contact form and home-page announcements) were built by Shikhar._

### Sessions and cookies

- **Session.** `session_start()` runs on every page (in `includes/db.php`). After login, `$_SESSION` holds `user_id`, `user_name`, `user_email` and `role`. PHP keeps the session ID in the `PHPSESSID` cookie, which is set to `HttpOnly` so JavaScript cannot read it. `logout.php` destroys the session.
- **Cookie.** "Remember my email" on the login page saves a `remember_email` cookie for 30 days. Next time, the email box is filled in automatically. Unticking the box deletes the cookie.

---

## 4. Tools and languages used

| Tool / language | Used for |
|---|---|
| HTML5 | page structure |
| CSS3 | layout, colours and mobile design (`assets/styles.css`) |
| JavaScript | small checks in the browser (`assets/app.js`) |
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
