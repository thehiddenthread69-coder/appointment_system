# ApptTrack — Web-Based Appointment Tracking System
### College Mini Project | PHP + MySQL + Bootstrap 5

---

## 1. Project Overview

ApptTrack is an advanced full-stack web application that lets users register, log in, book appointments, track their status in real time, view visual calendar schedules, and receive in-app notifications. Administrators get a comprehensive dashboard complete with **Chart.js visual analytics**, master calendar views, service category management, user/appointment controls, contact message handling, and **CSV data export** capabilities.

**Core goals**
- Replace manual/offline appointment scheduling with a simple online workflow.
- Prevent double-booking / time slot conflicts on the same date & time.
- Give users full visibility into the status and history of every request they make.
- Provide admins with interactive data analytics and report generation tools.

**Key features**
- Secure registration & login (bcrypt password hashing, server + client validation)
- User dashboard: profile, booking, history, status tracking, notifications, calendar view
- Auto-generated Appointment IDs (e.g. `APT-2026-0001`)
- **Time Slot Conflict Prevention**: Prevents double-booking at the exact same date and time.
- Appointment status lifecycle: **Pending → Approved → Completed**, or **Rejected**
- **In-App Real-time Notifications**: Alert users when their appointment status or remarks are updated.
- **Admin Dashboard with Chart.js Analytics**: Visual Doughnut & Bar charts for appointment status distribution and category trends.
- **Master & User Calendar Views (FullCalendar.js)**: Visual schedule tracking with status color-coding.
- **Dynamic Category Management**: Admins can create, edit, activate, deactivate, or delete service categories.
- **Contact Message Management**: Admins can view and respond to public inquiries sent via the Contact Us page.
- **CSV Data Export**: Download filtered appointment reports directly as a CSV file.
- Search by Appointment ID, filter by status, sort by date, pagination
- Profile picture upload
- Responsive Bootstrap 5 UI with modern gradients and light/dark mode toggle
- Home, About, FAQ, and Contact Us pages

---

## 2. Technology Stack

| Layer      | Technology                          |
|------------|--------------------------------------|
| Frontend   | HTML5, CSS3, JavaScript, Bootstrap 5, Chart.js, FullCalendar.js |
| Backend    | PHP 8 (procedural, mysqli + prepared statements) |
| Database   | MySQL / MariaDB                     |
| Server     | Apache (via XAMPP)                  |

---

## 3. System Architecture

```
                       ┌───────────────────────┐
                       │        Browser         │
                       │(HTML/CSS/JS/Bootstrap/│
                       │Chart.js/FullCalendar) │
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
                       │             booking,     │
                       │             calendar,    │
                       │             notifs)      │
                       │  admin/    (dashboard,   │
                       │             categories,  │
                       │             messages,    │
                       │             exports)     │
                       └───────────┬────────────┘
                                   │ mysqli (prepared statements)
                                   ▼
                       ┌───────────────────────┐
                       │        MySQL             │
                       │  users / admin /          │
                       │  appointments /          │
                       │  categories /            │
                       │  notifications /         │
                       │  contact_messages        │
                       └───────────────────────┘
```

---

## 4. Folder Structure

```
appointment_system/
├── admin/
│   ├── admin_login.php
│   ├── admin_logout.php
│   ├── admin_dashboard.php        # Chart.js visual analytics
│   ├── calendar.php               # FullCalendar master schedule view
│   ├── manage_appointments.php    # Appointment status updates & notifications
│   ├── manage_categories.php      # Service category CRUD
│   ├── manage_messages.php        # Contact Us form inquiries
│   ├── manage_users.php           # User account management
│   └── export_appointments.php    # CSV Report generation
├── user/
│   ├── dashboard.php
│   ├── book_appointment.php       # Booking form with conflict check
│   ├── calendar.php               # Personal schedule calendar
│   ├── my_appointments.php
│   ├── appointment_status.php
│   ├── notifications.php          # Real-time in-app notification center
│   └── edit_profile.php
├── includes/
│   ├── header.php                 # Dynamic notification badge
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
│   ├── schema.sql                 # Complete database tables & seeds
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

**`categories`**
| Column      | Type                    | Notes                       |
|-------------|-------------------------|-----------------------------|
| id          | INT, PK, AI             |                             |
| name        | VARCHAR(50), UNIQUE     | Service name                |
| description | VARCHAR(255)            | Short service description   |
| status      | ENUM('Active','Inactive')| Default: `Active`          |
| created_at  | TIMESTAMP               |                             |

**`appointments`**
| Column            | Type                                              | Notes                          |
|-------------------|----------------------------------------------------|----------------------------------|
| id                | INT, PK, AI                                        |                                  |
| appointment_code  | VARCHAR(20), UNIQUE                                | e.g. `APT-2026-0001`, auto-generated |
| user_id           | INT, FK → users(id)                                | ON DELETE CASCADE                |
| title             | VARCHAR(150)                                       |                                  |
| description       | TEXT                                               |                                  |
| category          | VARCHAR(50)                                        | Dynamic category selection       |
| appointment_date  | DATE                                                |                                  |
| appointment_time  | TIME                                                |                                  |
| status            | ENUM('Pending','Approved','Rejected','Completed')  | default `Pending`                |
| remarks           | TEXT                                               | set by admin                     |
| created_at        | TIMESTAMP                                          |                                  |
| updated_at        | TIMESTAMP                                          |                                  |

**`notifications`**
| Column     | Type         | Notes                        |
|------------|--------------|------------------------------|
| id         | INT, PK, AI  |                              |
| user_id    | INT, FK      | FK → users(id)               |
| message    | TEXT         | Notification body text       |
| is_read    | TINYINT(1)   | `0` = Unread, `1` = Read     |
| created_at | TIMESTAMP    |                              |

**`contact_messages`** — stores submissions from the public Contact Us form.

---

## 6. Installation Steps (XAMPP)

1. **Install XAMPP** (https://www.apachefriends.org/) and start **Apache** and **MySQL**.

2. **Copy the project** into your XAMPP `htdocs` folder:
   ```
   C:\xampp\htdocs\appointment_system      (Windows)
   /Applications/XAMPP/htdocs/appointment_system   (Mac)
   /opt/lampp/htdocs/appointment_system    (Linux)
   ```

3. **Create & Import the database**:
   - Open `http://localhost/phpmyadmin`
   - Click **Import**, choose `database/schema.sql`, and click **Go**.
   - This creates `appointment_tracking_system` with all tables, initial categories, and default admin credentials.

4. **Fix the admin password hash** (one-time step):
   - Visit `http://localhost/appointment_system/database/seed_admin.php` in your browser.
   - Default admin login: **username:** `admin` · **password:** `admin123`

5. **Run the application**:
   - Visit `http://localhost/appointment_system/` in your browser.

---

## 7. Default Credentials

| Role  | Username / Email | Password   |
|-------|-------------------|------------|
| Admin | `admin`           | `admin123` |
| User  | *(register via Sign Up page)* | — |

---

## 8. Security & Best Practices

- **SQL Injection Guard**: Prepared statements (`mysqli->prepare`) used across all query parameters.
- **XSS Protection**: All user inputs sanitized with `htmlspecialchars()` before outputting to HTML.
- **Bcrypt Password Hashing**: Passwords stored via PHP `password_hash()` and verified via `password_verify()`.
- **Double-Booking Validation**: Prevents conflicting bookings at the application logic layer.