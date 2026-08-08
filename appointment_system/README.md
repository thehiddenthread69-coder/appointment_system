# ApptTrack — Web-Based Appointment Tracking System
### College Mini Project | PHP + MySQL + Bootstrap

---

## 1. Project Overview

ApptTrack is a full-stack web application that lets users register, log in, and
book appointments, then track their status in real time. Administrators get a
separate dashboard to review, approve, reject, or complete appointment requests,
leave remarks, and monitor system-wide statistics.

**Core goals**
- Replace manual/offline appointment scheduling with a simple online workflow.
- Give users full visibility into the status of every request they make.
- Give admins one place to manage all appointments and users.

**Key features**
- Secure registration & login (bcrypt password hashing, server + client validation)
- User dashboard: profile, booking, history, status tracking, cancellation
- Auto-generated Appointment IDs (e.g. `APT-2026-0001`)
- Appointment status lifecycle: **Pending → Approved → Completed**, or **Rejected**
- Admin dashboard: statistics, approve/reject/complete, remarks, search & filter
- Search by Appointment ID, filter by status, sort by date, pagination
- Profile picture upload
- Responsive Bootstrap 5 UI with a light/dark mode toggle
- Home, About, FAQ, and Contact Us pages (with a working contact form)

---

## 2. Technology Stack

| Layer      | Technology                          |
|------------|--------------------------------------|
| Frontend   | HTML5, CSS3, JavaScript, Bootstrap 5 |
| Backend    | PHP 8 (procedural, mysqli + prepared statements) |
| Database   | MySQL / MariaDB                     |
| Server     | Apache (via XAMPP)                  |

---

## 3. System Architecture

```
                       ┌───────────────────────┐
                       │        Browser         │
                       │  (HTML/CSS/JS/Bootstrap)│
                       └───────────┬────────────┘
                                   │ HTTP(S)
                                   ▼
                       ┌───────────────────────┐
                       │     Apache + PHP        │
                       │  ─────────────────────  │
                       │  config/   (db, session) │
                       │  includes/ (header,      │
                       │             footer,      │
                       │             sidebars)    │
                       │  user/     (dashboard,   │
                       │             booking,      │
                       │             tracking)     │
                       │  admin/    (dashboard,    │
                       │             management)   │
                       └───────────┬────────────┘
                                   │ mysqli (prepared statements)
                                   ▼
                       ┌───────────────────────┐
                       │        MySQL             │
                       │  users / admin /          │
                       │  appointments /            │
                       │  contact_messages          │
                       └───────────────────────┘
```

**Request flow (example — booking an appointment):**
1. User logs in → session created (`$_SESSION['user_id']`).
2. User opens `user/book_appointment.php`, fills the form, submits (POST).
3. Server validates input, generates a unique `appointment_code`.
4. Row inserted into `appointments` with `status = 'Pending'`.
5. User is redirected to `my_appointments.php` with a success flash message.
6. Admin reviews it in `admin/manage_appointments.php` and updates status/remarks.
7. User sees the updated status next time they view their dashboard or track by ID.

---

## 4. Folder Structure

```
appointment_system/
├── admin/
│   ├── admin_login.php
│   ├── admin_logout.php
│   ├── admin_dashboard.php
│   ├── manage_appointments.php
│   └── manage_users.php
├── user/
│   ├── dashboard.php
│   ├── book_appointment.php
│   ├── my_appointments.php
│   ├── appointment_status.php
│   └── edit_profile.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── sidebar_user.php
│   └── sidebar_admin.php
├── config/
│   ├── db.php
│   └── session.php
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   └── uploads/profile_pics/
├── database/
│   ├── schema.sql
│   └── seed_admin.php
├── index.php
├── about.php
├── faq.php
├── contact.php
├── register.php
├── login.php
├── logout.php
└── README.md
```

---

## 5. Database Design

### 5.1 Tables

**`users`**
| Column        | Type          | Notes                     |
|---------------|---------------|----------------------------|
| id            | INT, PK, AI   |                            |
| full_name     | VARCHAR(100)  |                            |
| email         | VARCHAR(100)  | UNIQUE                    |
| phone         | VARCHAR(20)   |                            |
| password      | VARCHAR(255)  | bcrypt hash               |
| profile_pic   | VARCHAR(255)  | default: `default.png`    |
| created_at    | TIMESTAMP     |                            |
| updated_at    | TIMESTAMP     |                            |

**`admin`**
| Column     | Type         | Notes            |
|------------|--------------|--------------------|
| id         | INT, PK, AI  |                    |
| username   | VARCHAR(50)  | UNIQUE             |
| password   | VARCHAR(255) | bcrypt hash        |
| full_name  | VARCHAR(100) |                    |
| created_at | TIMESTAMP    |                    |

**`appointments`**
| Column            | Type                                              | Notes                          |
|-------------------|----------------------------------------------------|----------------------------------|
| id                | INT, PK, AI                                        |                                  |
| appointment_code  | VARCHAR(20), UNIQUE                                | e.g. `APT-2026-0001`, auto-generated |
| user_id           | INT, FK → users(id)                                | ON DELETE CASCADE                |
| title             | VARCHAR(150)                                       |                                  |
| description       | TEXT                                               |                                  |
| category          | VARCHAR(50)                                        |                                  |
| appointment_date  | DATE                                                |                                  |
| appointment_time  | TIME                                                |                                  |
| status            | ENUM('Pending','Approved','Rejected','Completed')  | default `Pending`                |
| remarks           | TEXT                                               | set by admin                     |
| created_at        | TIMESTAMP                                          |                                  |
| updated_at        | TIMESTAMP                                          |                                  |

**`contact_messages`** — stores submissions from the public Contact Us form.

### 5.2 ER Diagram (description)

- **users (1) —— (many) appointments**: one user can create many appointments;
  each appointment belongs to exactly one user (`appointments.user_id` is a
  foreign key referencing `users.id`, `ON DELETE CASCADE`).
- **admin** is a standalone table — admins are not linked to appointments by a
  foreign key; instead, any admin can act on any appointment through the
  application layer (their identity is only tracked via the session, not
  stored per-row, to keep the schema simple for a mini-project).
- **contact_messages** is standalone — it just logs form submissions, with no
  relationship to the other tables.

Textual ER notation:
```
users(id) 1 ────< appointments(user_id)
admin(id)         [no FK — administrative role, acts on appointments via app logic]
contact_messages  [standalone]
```

---

## 6. Installation Steps (XAMPP)

1. **Install XAMPP** (https://www.apachefriends.org/) if you haven't already,
   and start the **Apache** and **MySQL** modules from the XAMPP Control Panel.

2. **Copy the project** into your XAMPP `htdocs` folder:
   ```
   C:\xampp\htdocs\appointment_system      (Windows)
   /Applications/XAMPP/htdocs/appointment_system   (Mac)
   /opt/lampp/htdocs/appointment_system    (Linux)
   ```

3. **Create the database**:
   - Open `http://localhost/phpmyadmin`
   - Click **Import**, choose `database/schema.sql`, and click **Go**.
   - This creates the `appointment_tracking_system` database with all tables
     and a placeholder admin row.

4. **Fix the admin password hash** (one-time step):
   - Visit `http://localhost/appointment_system/database/seed_admin.php`
     in your browser. This sets a proper bcrypt hash for the default admin.
   - Default admin login: **username:** `admin` · **password:** `admin123`
   - Delete `seed_admin.php` afterward for security.

5. **Configure the database connection** (only if your MySQL setup differs
   from XAMPP defaults):
   - Open `config/db.php` and update `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`.

6. **Run the app**:
   - Visit `http://localhost/appointment_system/`
   - Register a new user account, or log in as admin via the "Admin Login"
     link on the login page.

7. **Profile picture uploads** require the `assets/uploads/profile_pics/`
   folder to be writable by the web server (already included with a default
   avatar; on Linux/Mac you may need `chmod -R 755 assets/uploads`).

---

## 7. Default Credentials

| Role  | Username / Email | Password   |
|-------|-------------------|------------|
| Admin | `admin`           | `admin123` |
| User  | *(register your own via the Sign Up page)* | — |

---

## 8. Notes on Additional Features

- **Email notifications**: placeholders are left in `contact.php` and
  `user/book_appointment.php` (commented `mail(...)` calls) — wire these up
  to an SMTP library like PHPMailer in a production deployment.
- **Search by Appointment ID**: available on `user/appointment_status.php`.
- **Search / filter / sort / pagination**: implemented on both
  `user/my_appointments.php` and `admin/manage_appointments.php`
  and `admin/manage_users.php`, using prepared statements throughout.
- **Dark mode**: toggled via the moon/sun icon in the navbar; the preference
  is saved in `localStorage` so it persists across page loads.
- **Security**: all queries use prepared statements (mysqli), all passwords
  are hashed with bcrypt (`password_hash`/`password_verify`), and all output
  is escaped with `htmlspecialchars()` to prevent XSS.

---

## 9. Possible Extensions

- Role-based multi-admin accounts with activity logs
- Real email/SMS notifications on status change
- Calendar view (FullCalendar.js) for admins
- Appointment reminders (cron + email)
- REST API layer for a mobile app
