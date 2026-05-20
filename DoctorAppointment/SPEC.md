# Doctor Appointment System - Specification

## 1. Project Overview

**Project Name:** Dr. Appointment Management System
**Project Type:** Full-stack Web Application
**Core Functionality:** A psychiatrist appointment booking system with OTP verification, role-based dashboards, appointment management, and advanced slot scheduling
**Target Users:** Psychiatrist (Admin), Staff (SuperUser), Patients (Visitors), General Public (Guest)

---

## 2. Technology Stack

- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Backend:** PHP
- **Database:** MySQL
- **Database Name:** DrAppointment
- **Database Password:** !!Dr@2026!!
- **Admin Emails:** udaykarve@gmail.com, karveUdayRavindra@gmail.com

---

## 3. User Types & Permissions

| User Type | Permissions |
|----------|-------------|
| **Administrator** | Full access: manage users, book appointments, view dashboard, notes, prescriptions, activate/deactivate users |
| **SuperUser** | Same as Admin except: cannot activate/deactivate admins |
| **Visitor** | Book own appointments, view own appointments, view own notes |
| **Guest** | View login/signup pages only |

---

## 4. UI/UX Specification

### Color Palette
- **Primary:** #1e3a5f (Dark Navy Blue)
- **Secondary:** #3498db (Ocean Blue)
- **Accent:** #e74c3c (Coral Red)
- **Success:** #27ae60 (Emerald Green)
- **Warning:** #f39c12 (Amber)
- **Background:** #f8f9fa (Light Gray)
- **Card Background:** #ffffff (White)
- **Text Primary:** #2c3e50 (Dark Slate)
- **Text Secondary:** #7f8c8d (Gray)

### Slot Colors
- **Available:** #ffffff (White)
- **Booked by Visitor:** #ff69b4 (Hot Pink)
- **Auto-booked (Next Appointment):** #87CEEB (Sky Blue)

### Typography
- **Primary Font:** 'Playfair Display', serif (Headings)
- **Secondary Font:** 'Source Sans Pro', sans-serif (Body)
- **Heading Sizes:** H1: 2.5rem, H2: 2rem, H3: 1.5rem
- **Body Size:** 1rem
- **Line Height:** 1.6

### Layout
- **Max Width:** 1400px
- **Sidebar Width:** 280px
- **Card Padding:** 24px
- **Border Radius:** 12px
- **Box Shadow:** 0 4px 20px rgba(0,0,0,0.08)

### Responsive Breakpoints
- **Desktop:** > 1024px
- **Tablet:** 768px - 1024px
- **Mobile:** < 768px

---

## 5. Database Schema

### users
| Column | Type | Description |
|--------|------|-------------|
| id | INT AUTO_INCREMENT | Primary Key |
| user_type | ENUM('admin','superuser','visitor','guest') | User role |
| full_name | VARCHAR(100) | Full name |
| email | VARCHAR(100) | Unique email |
| phone | VARCHAR(20) | Phone number |
| password | VARCHAR(255) | Hashed password |
| is_active | TINYINT(1) | 1=active, 0=inactive |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Update timestamp |

### appointments
| Column | Type | Description |
|--------|------|-------------|
| id | INT AUTO_INCREMENT | Primary Key |
| visitor_id | INT | Foreign Key to users |
| booking_type | ENUM('visitor','vip') | Booking method |
| appointment_date | DATE | Appointment date |
| time_slot | TIME | 30-minute slot |
| status | ENUM('scheduled','completed','cancelled') | Status |
| notes | TEXT | Session notes |
| psychological_analysis | TEXT | Analysis notes |
| prescription | TEXT | Prescription details |
| next_appointment_date | DATE | Auto-booked next date |
| next_time_slot | TIME | Auto-booked next time |
| created_at | DATETIME | Creation timestamp |
| updated_at | DATETIME | Update timestamp |

### otp_verification
| Column | Type | Description |
|--------|------|-------------|
| id | INT AUTO_INCREMENT | Primary Key |
| email | VARCHAR(100) | User email |
| otp_code | VARCHAR(6) | 6-digit OTP |
| expires_at | DATETIME | Expiration time |
| is_used | TINYINT(1) | OTP used status |

---

## 6. Page Specifications

### 6.1 Login Page (/index.html)
- Clean, centered card design
- Email and password fields
- "Remember me" checkbox
- Login button with hover animation
- "Forgot Password" link
- Signup link for visitors

### 6.2 Visitor Signup Page (/signup.html)
- Full name input
- Phone number input (with validation)
- Email input (with validation)
- OTP sent to email
- OTP verification input
- Password creation
- Confirm password

### 6.3 Guest Home Page (/home.html)
- Hero section with doctor info
- Quick login/signup buttons
- Services overview
- Contact information

### 6.4 Appointment Booking Page (/book.html)
- Calendar date picker
- Time slot grid (30-minute intervals)
- Color-coded slots:
  - White: Available
  - Pink: Booked by visitor
  - Sky Blue: Auto-booked next appointment
- Booking confirmation modal
- Display available slots dynamically

### 6.5 Dashboard - Admin/SuperUser (/dashboard.html)

#### Sidebar Navigation
- Logo and user name
- Menu items:
  - Dashboard (home icon)
  - Appointments (calendar icon)
  - Users Management (users icon)
  - Book for Visitor (plus icon)
  - My Profile (user icon)
  - Settings (gear icon)
  - Logout

#### Dashboard Home Section
- **Quick Stats Cards:**
  - Total Visitors (count)
  - Today's Appointments (count)
  - Pending Sessions (count)
  - Completed Sessions (count)
- **Today's Appointments Table:**
  - Patient name
  - Time slot
  - Status
  - Actions (view notes, mark complete)
- **Quick Actions:**
  - Book new appointment
  - Add new visitor

#### Users Management Section
- User list with filters
- Activate/Deactivate toggle
- Change password modal
- Edit user modal

#### Book for Visitor Section (VIP Booking)
- Visitor search/select
- Date picker
- Time slot picker
- Auto-generate credentials option
- Password email toggle

#### Notes & Analysis Section
- Session notes textarea (rich text)
- Psychological analysis section
- Important information checklist
- Prescription textarea
- Next appointment section:
  - Date picker
  - Time slot picker
  - Auto-book checkbox

---

## 7. Functional Specifications

### 7.1 OTP Verification Flow
1. Visitor enters email and phone
2. System validates uniqueness
3. OTP generation (6 digits)
4. Email sent to user
5. User enters OTP
6. System validates and creates temp session
7. User sets password
8. Account created

### 7.2 Appointment Booking Flow
1. User selects date
2. System loads available time slots
3. User selects slot
4. Confirmation modal
5. Slot turns pink (if visitor book)
6. Admin/superuser notified via email

### 7.3 Auto-Book Next Appointment
1. Admin/superuser adds next appointment in notes
2. System creates auto-booked slot (sky blue)
3. Visitor can see but cannot book over
4. Email notification sent

### 7.4 Email Notifications
- **New Appointment:** To admin/superuser emails
- **VIP Account Created:** Password to visitor email
- **Account Activated/Deactivated:** Status email

### 7.5 User Management
- List all users with filters
- Activate/deactivate any user
- Change password for any user
- VIP booking creates auto-password

---

## 8. API Endpoints

### Authentication
- POST /api/login.php - User login
- POST /api/logout.php - User logout
- POST /api/send-otp.php - Send OTP to email
- POST /api/verify-otp.php - Verify OTP
- POST /api/signup.php - Visitor signup
- POST /api/change-password.php - Change password

### Appointments
- GET /api/appointments.php - Get appointments
- POST /api/book-appointment.php - Book appointment
- PUT /api/update-appointment.php - Update appointment
- GET /api/slots.php - Get available slots

### Users
- GET /api/users.php - Get all users
- POST /api/create-user.php - Create user (admin)
- PUT /api/toggle-user.php - Activate/deactivate
- PUT /api/update-user.php - Update user

### Notes
- GET /api/notes.php - Get notes
- POST /api/save-notes.php - Save notes

---

## 9. Visual Effects & Animations

- **Card hover:** Subtle lift effect (translateY -4px)
- **Button hover:** Background color shift with 0.3s transition
- **Slot click:** Pulse animation on select
- **Page transitions:** Fade in 0.4s
- **Modal:** Slide down with fade
- **Stats cards:** Count-up animation on load
- **Table rows:** Staggered fade-in

---

## 10. Acceptance Criteria

1. ✅ Visitor can signup with phone/email and OTP verification
2. ✅ Admin and SuperUser can login to dashboard
3. ✅ Dashboard shows quick stats and today's appointments
4. ✅ Visitor can book 30-minute time slots
5. ✅ Slots are color-coded (white/pink/sky blue)
6. ✅ Admin can book for VIP visitors with auto-password
7. ✅ Admin can activate/deactivate users
8. ✅ Admin can change password for any user
9. ✅ Session notes with psychological analysis form
10. ✅ Prescription and next appointment auto-booking
11. ✅ Email notifications to admin emails
12. ✅ Beautiful, responsive UI with specified colors