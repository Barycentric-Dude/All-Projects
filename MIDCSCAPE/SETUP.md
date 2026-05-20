# Doctor Appointment Booking System - Setup Documentation

## Overview
A PHP-based doctor appointment booking system with 30-minute counseling sessions, user registration with OTP email verification, and admin panel.

---

## System Requirements
- PHP 8.0 or higher
- Composer (for PHPMailer)
- IIS 10.0 (Windows) or PHP built-in server
- SMTP server (Gmail recommended)

---

## Project Structure
```
C:\MIDCSCAPE\
├── index.php              # Main entry point (router)
├── router.php             # URL router for clean URLs
├── config.php             # Configuration settings
├── web.config             # IIS URL Rewrite configuration
├── composer.json          # PHP dependencies (PHPMailer)
├── vendor/                # Composer dependencies
├── api/                   # API endpoints
│   ├── auth.php           # Login, Register, OTP
│   ├── appointments.php    # Booking, slots
│   └── admin.php          # Admin panel API
├── data/                  # JSON data storage
│   ├── users.json         # Registered users
│   ├── appointments.json  # Booked appointments
│   └── otp.json          # Pending OTP verifications
├── templates/             # Page templates
│   ├── header.php         # Navigation + logo placeholder
│   ├── footer.php
│   ├── home.php, about.php, contact.php, services.php, faq.php
│   ├── login.php, register.php
│   ├── dashboard.php      # User appointments
│   └── admin.php         # Admin panel
├── css/style.css          # Custom styles
├── js/main.js             # Frontend JavaScript
├── setup-iis.bat          # IIS setup script
└── start-server.bat       # Start PHP server
```

---

## Configuration

### Admin Credentials
- **Username**: `Admin`
- **Password**: `Jan2026`

### Email Settings (api/auth.php)
```php
$mail->Username = 'KWSolutions@gmail.com';
$mail->Password = '!!Mar@2026';  // Use App Password for Gmail
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mail->Port = 465;
```

### Booking Settings (config.php)
```php
define('SESSION_DURATION', 30);    // 30 minutes
define('WORKING_START', 9);        // 9:00 AM
define('WORKING_END', 17);         // 5:00 PM
define('CALENDAR_START', '2026-04-01');
define('CALENDAR_END', '2030-01-01');
define('OTP_EXPIRY', 600);         // 10 minutes
```

---

## Gmail App Password Setup
1. Go to https://myaccount.google.com/security
2. Enable **2-Step Verification**
3. Go to **App Passwords** (search in settings)
4. Create new app password for "Mail"
5. Replace password in `api/auth.php` line 25

---

## Running the Application

### Option 1: PHP Built-in Server
```cmd
cd C:\MIDCSCAPE
php -S 0.0.0.0:6788 router.php
```
Or use `start-server.bat`

### Option 2: IIS (Port 6788)
Run as **Administrator**:
```cmd
C:\MIDCSCAPE\setup-iis.bat
```
Or manually in IIS Manager:
1. Create Application Pool: `AppointmentAppPool` (Managed Runtime: v8.0)
2. Create Website: `AppointmentBooking` on port 6788
3. Point to `C:\MIDCSCAPE`
4. Ensure URL Rewrite module is installed

---

## Features

### Pages (Mobile Responsive)
| Page | URL | Description |
|------|-----|-------------|
| Home | `?page=home` | Landing page with info |
| About | `?page=about` | About us |
| Services | `?page=services` | Services offered |
| FAQ | `?page=faq` | Frequently asked questions |
| Contact | `?page=contact` | Contact information |
| Login | `?page=login` | Sign in (Admin/User) |
| Register | `?page=register` | Sign up with OTP |
| Dashboard | `?page=dashboard` | Book/view appointments |
| Admin | `?page=admin` | Admin panel |

### API Endpoints
| Endpoint | Method | Description |
|----------|--------|-------------|
| `api/auth.php?action=register` | POST | Sign up (sends OTP) |
| `api/auth.php?action=verify` | POST | Verify OTP |
| `api/auth.php?action=login` | POST | User login |
| `api/auth.php?action=logout` | POST | Logout |
| `api/auth.php?action=resend` | POST | Resend OTP |
| `api/appointments.php?action=slots&date=YYYY-MM-DD` | GET | Available time slots |
| `api/appointments.php?action=book` | POST | Book appointment |
| `api/appointments.php?action=my` | GET | User's appointments |
| `api/admin.php?action=stats` | GET | Dashboard stats |
| `api/admin.php?action=appointments` | GET | All appointments |
| `api/admin.php?action=users` | GET | All users |

### Booking Rules
- Sessions: 30 minutes each
- Working hours: 9:00 AM - 5:00 PM
- Available: Monday - Saturday
- Calendar range: April 1, 2026 - January 1, 2030
- No cancellation/rescheduling

---

## Sample Data

### Demo Users (data/users.json)
| Email | Password | Name |
|-------|----------|------|
| john.smith@email.com | password123 | John Smith |
| sarah.j@email.com | password123 | Sarah Johnson |
| mike.davis@email.com | password123 | Mike Davis |

### Sample Appointments (data/appointments.json)
8 pre-populated appointments across various dates.

---

## Logo Placeholder
The navbar has a logo placeholder (class: `logo-placeholder`) in `templates/header.php`. Replace with actual logo:
```html
<img src="path/to/logo.png" alt="Logo" class="logo-placeholder" id="nav-logo">
```

---

## Troubleshooting

### Email Not Sending
1. Use Gmail App Password (not regular password)
2. Check server error logs
3. Verify SMTP settings in `api/auth.php`

### IIS Issues
1. Install URL Rewrite module
2. Ensure PHP is configured as FastCGI
3. Check application pool settings

### Session Issues
Ensure `session_start()` is called in `index.php` and `config.php`

---

## Technology Stack
- **Backend**: PHP 8.5 (Pure PHP, no framework)
- **Frontend**: Bootstrap 5 + Flatpickr
- **Data Storage**: JSON files
- **Email**: PHPMailer 7.x
- **Server**: IIS 10 or PHP built-in

---

## Access URLs
- **Local**: http://localhost:6788
- **Admin**: http://localhost:6788/?page=admin (Admin/Jan2026)
- **Dashboard**: http://localhost:6788/?page=dashboard

---

*Document generated: April 2026*