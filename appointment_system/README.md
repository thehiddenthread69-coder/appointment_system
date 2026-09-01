# ApptTrack — Web-Based Appointment Tracking System
### College Mini Project | PHP + MySQL + Bootstrap 5

---

## 1. Project Overview

ApptTrack is an enterprise-ready full-stack web application that lets users register, log in, book appointments, attach supporting documents, track their status in real time, view visual calendar schedules, receive in-app notifications, and download printable PDF booking passes.

Administrators get a comprehensive management dashboard complete with **Chart.js visual analytics**, master calendar views, service category CRUD, user & appointment controls, document viewer, contact message inbox, user feedback/reviews monitor, and **CSV data export** capabilities.

**Core goals**
- Replace manual/offline appointment scheduling with a streamlined online workflow.
- Prevent double-booking / time slot conflicts on the same date & time.
- Give users full visibility into the status and history of every request they make.
- Allow users to attach document proofs and download verified PDF booking passes with QR codes.
- Provide admins with interactive data analytics, user feedback monitoring, and report generation tools.

**Key features**
- **Secure Registration & Authentication**: Bcrypt password hashing, server + client validation.
- **Document Attachment Upload**: Users can attach PDF, DOC, or image files (prescriptions, ID proofs) during booking.
- **Printable PDF Booking Pass / Slip**: Downloadable pass with appointment details, status badge, and dynamic QR Code verification.
- **Time Slot Conflict Prevention**: Application-level validation prevents double-booking at the exact same date and time.
- **User Rating & Review System**: Users can leave a 5-star rating and feedback review for `Completed` appointments.
- **In-App Real-time Notifications**: Alerts users when their appointment status or remarks are updated by an admin.
- **Admin Dashboard with Chart.js Analytics**: Visual Doughnut & Bar charts for status distribution and service category trends.
- **Interactive FullCalendar.js Views**: Clickable event modals for users and master calendar for admins.
- **Dynamic Category Management**: Admins can create, edit, activate, deactivate, or delete service categories.
- **Contact Message Management**: Admin inbox for viewing and managing public contact form inquiries.
- **User Feedback & Reviews Monitor**: Dedicated admin dashboard for tracking average ratings and review comments.
- **CSV Data Export**: Download filtered appointment reports directly as a CSV file.
- Search by Appointment ID, filter by status, sort by date, pagination.
- Responsive, clean Bootstrap 5 UI with modern gradients.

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
                       │             reviews,     │
                       │             passes)      │
                       │  admin/    (dashboard,   │
                       │             categories,  │
                       │             messages,    │
                       │             reviews,     │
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
                       │  reviews /               │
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
│   ├── manage_appointments.php    # Status updates, doc viewer & notifications
│   ├── manage_categories.php      # Service category CRUD
│   ├── manage_messages.php        # Contact Us form inquiries
│   ├── manage_reviews.php         # User reviews & star ratings monitor
│   ├── manage_users.php           # User account management
│   └── export_appointments.php    # CSV Report generation
├── user/
│   ├── dashboard.php
│   ├── book_appointment.php       # Booking form with doc upload & conflict check
│   ├── calendar.php               # Personal schedule calendar with event modals
│   ├── download_pass.php          # Printable PDF booking pass with QR Code
│   ├── rate_appointment.php       # 5-star rating & review page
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
│   └── session.php                # Email notification helper
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   └── uploads/
│       ├── profile_pics/
│       └── documents/            # User uploaded attachments
├── database/
│   ├── schema.sql                 # Complete database schema & seed data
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
| document_path     | VARCHAR(255)                                       | Attached document/ID proof path  |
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

**`reviews`**
| Column         | Type         | Notes                        |
|----------------|--------------|------------------------------|
| id             | INT, PK, AI  |                              |
| appointment_id | INT, FK      | UNIQUE → appointments(id)    |
| user_id        | INT, FK      | FK → users(id)               |
| rating         | TINYINT      | Rating score (1 to 5)        |
| review_text    | TEXT         | User feedback text           |
| created_at     | TIMESTAMP    |                              |

**`contact_messages`** — stores submissions from the public Contact Us form.

---

## 6. Installation & Deployment Guide (XAMPP)

1. **Install XAMPP**: Download and install [XAMPP](https://www.apachefriends.org/), then start **Apache** and **MySQL**.

2. **Deploy Project Files**:
   - Extract `appointment_system_updated.zip` or place the `appointment_system` folder into your XAMPP web root:
     - Windows: `C:\xampp\htdocs\appointment_system`
     - macOS: `/Applications/XAMPP/htdocs/appointment_system`
     - Linux: `/opt/lampp/htdocs/appointment_system`

3. **Import Database Schema**:
   - Open your browser and navigate to `http://localhost/phpmyadmin`.
   - Click **Import** tab, choose `appointment_system/database/schema.sql`, and click **Go**.
   - This automatically creates `appointment_tracking_system` database with all required tables, constraints, default categories, and admin account.

4. **Verify Admin Login**:
   - Visit `http://localhost/appointment_system/database/seed_admin.php` once in your browser to seed the bcrypt admin password.
   - Default Credentials:
     - **Role:** Admin
     - **Username:** `admin`
     - **Password:** `admin123`

5. **Launch Application**:
   - Open `http://localhost/appointment_system/` in your web browser.

---

## 7. Security & Best Practices

- **SQL Injection Prevention**: Prepared statements (`mysqli->prepare`) used for all query parameters.
- **XSS Sanitization**: All output rendering is escaped using `htmlspecialchars()`.
- **Bcrypt Password Security**: Passwords hashed using `password_hash()` and verified using `password_verify()`.
- **File Upload Protection**: Validates extension types and limits uploaded document size to 5MB.