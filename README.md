# Dynamic Personal Portfolio (PHP + MySQL + Bootstrap 5)

## Folder structure
```
portfolio/
  index.php  skills.php  projects.php  contact.php   public pages
  admin/     login, dashboard, project CRUD, messages, logout
  includes/  config.php (DB), functions.php (helpers), header.php, footer.php
  assets/    css/style.css, js/main.js
  database.sql   schema + sample data
  docs/TECHNICAL_REPORT.md
```

## Setup (XAMPP)
1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy the `portfolio` folder to `C:\xampp\htdocs\portfolio`.
3. Open http://localhost/phpmyadmin, click **Import**, choose `database.sql`, click **Go**
   (this creates the `portfolio_db` database with sample records).
4. If your MySQL user/password differ from root/empty, edit `includes/config.php`.
5. Open http://localhost/portfolio/

(Command-line alternative: `mysql -u root < database.sql`. Requires PHP 8.1+.)

## Admin login
URL: http://localhost/portfolio/admin/login.php
Sample account: `admin` / `Admin@12345`. Change it before submission, and send real credentials privately.
To set a new password, generate a hash with `php -r "echo password_hash('NewPass', PASSWORD_DEFAULT);"`
and update the `admins` table.

## Using the site
- Add, edit or delete projects at `/admin`. Changes appear on Home and Projects immediately.
- Skills, education and profile text (name, bio, email, career start date) are rows in the `skills`, `education` and `profile` tables. Edit them in phpMyAdmin.
- Contact messages are saved to the `messages` table and shown at `/admin/messages.php`.

## Features checklist
Semantic HTML, Bootstrap grid/navbar/cards, hover effects, accessible labelled forms, PDO prepared statements,
output escaping (`e()`), CSRF tokens, bcrypt passwords, session regeneration on login, login attempt limit,
honeypot spam field, http(s)-only URL validation.
JS: project search + category filter, dark/light theme toggle, date-based experience counter, contact form validation, collapsible navbar.

## Test plan (take a screenshot for each)
| # | Test | Expected |
|---|------|----------|
| 1 | Click every nav link on desktop and mobile width (DevTools) | Pages load, active link highlighted, navbar collapses on mobile |
| 2 | Add project in admin | Appears on Home and Projects without editing HTML |
| 3 | Edit, then delete a project | List and public page update |
| 4 | Add project with empty title / bad URL (`javascript:alert(1)`) | Server error list, nothing saved |
| 5 | Open `/admin/index.php` while logged out | Redirected to login |
| 6 | Log in with wrong password 5+ times | Error, then lockout message |
| 7 | Contact form with empty fields / bad email | JS highlights fields; disable JS to see PHP errors |
| 8 | Valid contact submission | Success message, row in `messages` table |
| 9 | Add project titled `<script>alert(1)</script>` | Shown as plain text, no popup |
| 10 | Search "go", click a category filter, toggle theme | Cards filter, theme persists on reload |
