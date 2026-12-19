# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users
- **Students** browse upcoming campus events, reserve 1 to N places (N set by an admin), cancel bookings, review events and manage their profile. They often use a phone, between classes.
- **Administrators** (events staff) create, edit and delete events, manage categories, venues, announcements and settings, read contact messages, and watch bookings and logins on a dashboard.
- **Markers / instructors** evaluate the project as coursework: they run it in XAMPP, read the code and README, and check each feature.

## Product Purpose
Campus Event Booking System: one place for students to find campus events and save a place for free, and for staff to run the event catalogue. Success means a student can go from discovering an event to holding a confirmed booking in a few steps, and an admin can see and manage everything without phpMyAdmin.

## Operating Context
- A graded team course project (Parts 1–3: design, front end, PHP/MySQL). Team: Tahmid, Tanjim, Shikhar (see README).
- Runs on XAMPP: Apache, PHP 8 and MySQL/MariaDB, database `campus_events` imported from `database/campus_events.sql`.
- XAMPP cannot send email; password reset uses email + student ID instead.

## Capabilities and Constraints
- Plain PHP pages with `mysqli` prepared statements, following the pattern documented in README (include db.php → handle POST → SELECT → header → HTML → footer). Keep this pattern readable for markers.
- 10 tables, each with `id`, `created_at`, `created_by`. The schema stays as it is (scope chosen: redesign + features without schema changes).
- Must be **self-contained**: no CDNs, web fonts from the internet or external libraries. It has to work offline in any marker's XAMPP.
- Pages must still work without JavaScript; JS is progressive enhancement only.
- Bookings are free ("places", not paid tickets). Only events dated today or later can be booked.

## Brand Commitments
- Name: **Campus Events** ("Your campus. Your community."). A generic, original identity. It must **not** imitate any real university's branding, even though the sample accounts use tru.ca addresses.

## Evidence on Hand
- Sample data in `database/campus_events.sql`: 8 events (5 upcoming, 3 past), 4 categories (Academic, Music, Social, Sport), 4 venues, 2 test accounts, 1 review, 2 announcements, 1 contact message.
- One uploaded event photo in `uploads/events/`. No other photography, testimonials or statistics; do not invent them.

## Product Principles
1. Discovery to booking in as few steps as possible.
2. Show the truth about availability: places left, booking closed and expired states are always clear.
3. The admin side is a tool: scannable, consistent, quick.
4. The code stays explainable: each enhancement is readable by a student marker.

## Accessibility & Inclusion
Keep the existing skip link, labelled forms, `aria-current` navigation and `role="status"` messages. Text contrast must meet WCAG AA, and motion must respect `prefers-reduced-motion`.
