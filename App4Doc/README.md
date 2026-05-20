# Dr. Appointment System

A professional psychiatrist appointment management web application with OTP-based patient registration, role-based dashboards, and 30-minute time slot booking.

---

## Features

- **User Roles**: Administrator, SuperUser, Visitor, Guest
- **OTP Registration**: Visitors signup with email OTP verification
- **Appointment Booking**: 30-minute time slot selection with 30-min interval
- **Slot Colors**:
  - 🟦 **Sky Blue** – Auto-booked (next appointment)
  - 🩷 **Pink** – Booked by Visitor
  - ⬜ **White** – Available
- **Admin Dashboard**: Quick stats, today's appointments, user management
- **VIP Booking**: Admin can register VIP patients with auto-generated passwords
- **User Management**: Activate/deactivate users, change passwords
- **Session Notes**: Record notes, psychological analysis, prescriptions
- **Auto-Booking**: Set next appointment which gets auto-booked as Sky Blue
- **Email Notifications**: OTP, appointment alerts, account status

---

## Technology Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Backend | PHP 8+ |
| Database | MySQL 8 |
| Email | Gmail SMTP (with App Password) |
| Fonts | Playfair Display, Source Sans 3 |
| Icons | Font Awesome 6 |

---

## File Structure

```
C:\DoctorAppointment\
├── api/
│   ├── appointments.php    – Appointment CRUD
│   ├── database.php        – MySQL PDO connection
│   ├── login.php           – User login
│   ├── logout.php          – Destroy session
│   ├── logo.php            – Clinic logo upload
│   ├── mailer.php          – Gmail SMTP sender
│   ├── send-otp.php        – Send OTP to email
│   ├── signup.php          – Visitor registration
│   ├── users.php           – User management
│   └── verify-otp.php      – OTP verification
├── css/
│   └── style.css           – Complete stylesheet
├── js/
│   ├── auth.js             – Login / signup logic
│   ├── book.js             – Visitor booking logic
│   └── dashboard.js        – Admin dashboard logic
├── uploads/                – Uploaded clinic logo
├── index.html              – Login / Signup page
├── home.html               – Landing page
├── book.html               – Visitor booking page
├── dashboard.html          – Admin / SuperUser dashboard
├── database.sql            – Schema + seed data
├── SPEC.md                 – Full specification document
├── start.bat               – Quick-start batch file
└── README.md               – This file
```

---

## Installation

### Prerequisites

- PHP 8.0 or higher
- MySQL 8.0
- Web Server (Apache / IIS / PHP built-in)
- Git (optional)

### Step 1 – Clone or Copy Files

```bash
git clone <repo-url> C:\DoctorAppointment
# OR simply copy all files to C:\DoctorAppointment
```

### Step 2 – Create Database

**Using MySQL CLI:**
```bash
mysql -u root -p!!April@2026!! < C:\DoctorAppointment\database.sql
```

**Using PHPMyAdmin / Workbench:**
1. Open database.sql
2. Execute the entire script

### Step 3 – Configure Database Credentials

**File:** `api/database.php`

```php
private $host     = 'localhost';
private $db_name  = 'DrAppointment';
private $username = 'root';
private $password = '!!April@2026!!';
```

### Step 4 – Configure Gmail SMTP (for Email)

**File:** `api/mailer.php`

```php
$apppwd = "your-16-char-app-password";  // Gmail App Password
$from   = "your-email@gmail.com";       // Sender Gmail address
```

**To get a Gmail App Password:**
1. Go to https://myaccount.google.com/security
2. Enable **2-Step Verification**
3. Go to https://myaccount.google.com/apppasswords
4. Generate for **Mail** + **Windows**
5. Copy the 16-character password

### Step 5 – Create Uploads Directory

```bash
mkdir C:\DoctorAppointment\uploads
```

---

## Running the Application

### Option A – PHP Built-in Server (Development)

```bash
php -S localhost:5959 -t C:\DoctorAppointment
```

Open http://localhost:5959 in your browser.

### Option B – IIS (Windows Server)

1. Open **IIS Manager**
2. Add a new site:
   - **Site Name**: DrAppointment
   - **Physical Path**: `C:\DoctorAppointment`
   - **Binding**: Port `5959`
3. Install **PHP Manager** for IIS
4. Add a handler mapping for `*.php` → `php-cgi.exe`
5. Ensure `php_pdo_mysql.dll` is enabled in php.ini

### Option C – Apache (XAMPP / WAMP)

1. Copy the folder to `C:\xampp\htdocs\doctor`
2. Start Apache + MySQL from XAMPP Control Panel
3. Open http://localhost/doctor

---

## Default Accounts

| Role | Email | Password |
|------|-------|----------|
| **Administrator** | udaykarve@gmail.com | password123 |
| **SuperUser** | karveUdayRavindra@gmail.com | password123 |

> ⚠️ **Change these passwords immediately after first login.**

---

## How to Use

### For Visitors

1. Open http://localhost:5959
2. Click **Patient Sign Up**
3. Enter Name, Phone, Email → Click **Send OTP**
4. Check email for OTP (logged in `api/email-log.txt` if no SMTP)
5. Enter OTP, set password → **Verify & Complete Registration**
6. Login with email + password
7. Select a date → click an available (white) slot → **Book Appointment**

### For Admin / SuperUser

1. Login with admin credentials
2. **Dashboard** – View stats & today's appointments
3. **Book for Patient** – Search existing patient or create VIP
4. **Users** – Activate/deactivate accounts, change passwords
5. **Session Notes** – Select an appointment → add notes, analysis, prescription → set next appointment date & slot (auto-books in Sky Blue)
6. **Clinic Settings** – Upload your clinic logo

---

## API Reference

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/login.php` | User login |
| POST | `/api/send-otp.php` | Send OTP to email |
| POST | `/api/verify-otp.php` | Verify OTP |
| POST | `/api/signup.php` | Register visitor |
| GET | `/api/appointments.php?action=getSlots&date=YYYY-MM-DD` | Get available slots |
| GET | `/api/appointments.php?action=getTodayAppointments` | Today's appointments |
| GET | `/api/appointments.php?action=getAllAppointments` | All appointments |
| POST | `/api/appointments.php` | Book appointment |
| PUT | `/api/appointments.php` | Update appointment / save notes |
| GET | `/api/users.php?action=getAllUsers` | List users |
| GET | `/api/users.php?action=getDashboardStats` | Stats for dashboard |
| POST | `/api/users.php` | Create user (admin) |
| PUT | `/api/users.php` | Toggle status / change password |
| GET/POST | `/api/logo.php` | Get / upload clinic logo |

---

## Troubleshooting

### "Network Error" when sending OTP

- Check `api/email-log.txt` for logged emails
- Verify Gmail App Password is correct in `api/mailer.php`
- Ensure `fsockopen()` is enabled in php.ini

### MySQL connection fails

- Verify MySQL is running: `Get-Service MySQL80`
- Check password in `api/database.php`
- Try: `mysql -u root -p!!April@2026!!`

### Blank page in browser

- PHP error is probably suppressed – check PHP error log
- Run from CLI: `php -S localhost:5959 -t C:\DoctorAppointment`
- Look for PHP parse errors in the terminal

---

## Specifications

See [SPEC.md](SPEC.md) for full system specification including:
- Color palette & typography
- Database schema
- UI/UX specifications
- All acceptance criteria

---

## Database Script

A complete database generation script is at **[database.sql](database.sql)**.

To regenerate the database at any time:
```bash
mysql -u root -p!!April@2026!! < C:\DoctorAppointment\database.sql
```

---

## Conversation & Setup Log

### April 27, 2026

#### Initial Project Creation
- Created HTML pages: `index.html`, `home.html`, `book.html`, `dashboard.html`
- Created CSS with full styling
- Created PHP API endpoints for login, signup, OTP, appointments, users
- Created JavaScript for all interactive functionality

#### Database Setup
- Initially used SQLite due to MySQL authentication issues
- Later switched to MySQL when correct password provided (`!!April@2026!!`)
- Created database `DrAppointment` with tables: `users`, `appointments`, `otp_verification`
- Inserted default admin accounts

#### Gmail SMTP Configuration
- First App Password: `guif lahe sdqy ysfd` – Rejected by Gmail
- Second App Password: `cuohbtwpwlprqlmi` – Working
- Sender email: `doctorbhat949@gmail.com`

#### Email System
- All emails logged to `api/email-log.txt`
- Gmail SMTP integration uses `stream_socket_enable_crypto` with STARTTLS on port 587
- Email notifications sent for: OTP verification, new appointments, VIP account creation, account status changes

#### Issue: Network Error during OTP
- **Cause:** Debug echo statements in `mailer.php` corrupted the JSON API response
- **Fix:** Removed all `echo` statements from `mailer.php`, cleaned `send-otp.php`

#### Feature: Clinic Logo Upload
- Added `api/logo.php` – handles GET/POST/DELETE for logo files
- Added "Clinic Settings" section in sidebar
- Logo stored in `uploads/logo.*` (removes previous on upload)
- Sidebar dynamically shows uploaded logo or default icon

#### Feature: Book Appointment Button (Visitor)
- Added prominent "Book Appointment" button below time slots
- Button is disabled until a slot is selected
- Shows selected date/time info text
- Resets when switching dates

---

## License

This project is for educational and professional demonstration purposes.

---

## Support

For support, contact: doctorbhat949@gmail.com