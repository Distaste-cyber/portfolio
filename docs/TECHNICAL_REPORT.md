# Technical Report: Dynamic Personal Portfolio Website
Author: Muhammad Azan | Course: (fill in) | Date: (fill in)

## 1. Introduction and objectives
A responsive, database-driven portfolio with four pages (About, Skills & Education, Projects, Contact) and a password-protected admin area for managing projects. Content comes from MySQL through PHP, so new records appear without editing HTML.

## 2. Requirements analysis
Map each brief requirement (1-10) to where it is met:
| Requirement | Implementation |
|---|---|
| Structure & navigation | 4 pages sharing `includes/header.php` / `footer.php`; semantic `<nav>`, `<main>`, `<section>`, `<article>`, headings, lists |
| Responsive UI | Bootstrap 5 grid, navbar, cards; custom CSS (`style.css`) for hover and timeline |
| Dynamic content | `projects`, `skills`, `education`, `profile` tables read by PHP loops |
| CRUD | `admin/project_form.php` (create/update), `admin/delete.php`, `admin/index.php` (read) |
| Contact form | `contact.php`: JS (`checkValidity`) + PHP validation, stored in `messages` |
| JavaScript | Search/filter, theme toggle, experience calculation, form validation |
| PHP & DB | PDO prepared statements, `e()` escaping, functions, loops, conditions |
| Testing | Section 7 |
| Deployment | README (XAMPP) |
| Originality | Own biography, projects, colour palette and layout |

## 3. System design
**Architecture:** browser -> PHP pages -> `includes/functions.php` -> PDO -> MySQL.
**ER description:** `admins(id, username, password_hash)`; `profile(k, v)`; `skills(id, name, category, level)`;
`education(id, institution, degree, start_year, end_year, details)`; `projects(id, title, description, category, tech_stack, image_url, project_url, created_at)`;
`messages(id, name, email, subject, message, created_at)`. (Insert an ER diagram here, e.g. from phpMyAdmin Designer.)
**Navigation map:** Home <-> Skills <-> Projects <-> Contact, plus Admin (login -> dashboard -> add/edit/delete, messages).
**UI/branding:** teal accent (#0f766e), light/dark themes. (Insert wireframes/screenshots.)

## 4. Implementation
Describe key files: `config.php` (PDO with exceptions, native prepared statements), `functions.php` (escaping, CSRF, flash messages, validation), page logic, and `main.js` modules. Include short code excerpts and screenshots.

## 5. Security
- SQL injection: all queries with user input use prepared statements.
- XSS: every output passes through `htmlspecialchars` via `e()`; URLs limited to http/https.
- CSRF: per-session token on every POST form, checked with `hash_equals`.
- Authentication: bcrypt `password_hash`/`password_verify`, `session_regenerate_id` on login, attempt limit, httponly + SameSite cookies, logout via POST.
- Authorization: `require_admin()` at the top of each admin page.
- Spam: hidden honeypot field in the contact form.

## 6. Deployment
XAMPP steps from README; optional hosting on any PHP 8.1+/MySQL host (update `config.php`, import `database.sql`, use HTTPS).

## 7. Testing and results
Use the 10-case table in README. For each: steps, expected result, actual result, screenshot. Include responsive screenshots at ~375px, ~768px and desktop width, and an unauthorized admin access attempt.

## 8. Limitations and future work
No image upload (URL only), single admin account, no pagination, skills/education edited via phpMyAdmin. Future: admin CRUD for skills/education, image uploads, rate limiting by IP, email notifications.

## 9. Conclusion
Summarise what was learned and how requirements were met.

## 10. References
Bootstrap 5.3 docs, PHP manual (PDO, password_hash), MySQL docs, OWASP Top 10.
