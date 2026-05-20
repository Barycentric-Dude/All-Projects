# EduSphere ERP

**Enterprise School & College Management System**

A comprehensive, enterprise-grade educational ERP system built with PHP, MySQL, Bootstrap 5, and modern web technologies. Designed for schools and colleges worldwide.

## Features

### Core Modules
- **Authentication & RBAC** - Multi-role login with granular permissions
- **Student Management** - Complete student lifecycle from admission to alumni
- **Teacher & Staff Management** - Profiles, allocation, attendance
- **Academic Structure** - Classes, subjects, chapters, timetable
- **Attendance System** - Daily tracking with QR support
- **Fees & Finance** - Fee structure, collections, receipts, reports
- **Examination System** - Exam scheduling, online tests, auto-evaluation
- **Question Bank** - Categorized questions with multiple types
- **Assignments** - Create, submit, grade workflow
- **Lesson Planning & LMS** - Daily plans, materials, syllabus tracking
- **Communication** - Messages, notifications, announcements
- **CMS & Public Website** - Dynamic pages, news, events, gallery
- **Reports & Analytics** - Comprehensive dashboards and exports
- **Multi-Campus** - Support for multiple institutions

### Technical Features
- MVC Architecture
- OOP PHP 8+
- Prepared SQL Statements
- CSRF Protection
- XSS Prevention
- Audit Logging
- REST-like API Ready
- Responsive Bootstrap 5 UI
- DataTables Integration
- Chart.js Analytics
- Dark/Light Theme Support

## System Requirements

- PHP 8.0 or higher
- MySQL 8.0 or higher
- Apache/Nginx web server
- mod_rewrite enabled
- PDO PHP Extension
- GD Library
- JSON PHP Extension
- Fileinfo PHP Extension

## Quick Installation

1. **Clone or download** the project to your web root
2. **Point your browser** to `http://your-server/install`
3. **Follow the wizard**:
   - Step 1: Enter database credentials and institution details
   - Step 2: Database schema installation
   - Step 3: Create super admin account
4. **Login** using the admin credentials you created

## Manual Installation

1. Create a MySQL database
2. Import `database/schema.sql` into your database
3. Import `database/seed.sql` for demo data (optional)
4. Configure `config/database.php` with your credentials
5. Set document root to the project directory
6. Ensure `uploads/`, `logs/`, and `temp/` directories are writable

## Directory Structure

```
edusphere/
├── config/          # Application configuration
├── controllers/     # MVC Controllers
├── models/          # Database Models
├── views/           # View Templates
│   ├── layouts/     # Header/Footer layouts
│   ├── auth/        # Login, register, password reset
│   └── dashboard/   # Role-based dashboards
├── helpers/         # Utility classes
├── database/        # SQL schema and seed data
├── install/         # Web installation wizard
├── api/             # REST API endpoints
├── assets/          # Compiled assets
├── css/             # Stylesheets
├── js/              # JavaScript files
├── uploads/         # User uploaded files
├── logs/            # Application logs
└── language/        # Language files
```

## Default Roles

| Role | ID | Description |
|------|----|-------------|
| Super Admin | 1 | Full system access |
| Admin | 2 | Administrative access |
| Teacher | 3 | Teacher access |
| Coordinator | 4 | Coordinator access |
| Student | 5 | Student access |
| Staff | 6 | Staff access |
| Parent | 7 | Parent access |

## Security

- All passwords hashed with bcrypt (cost 12)
- CSRF tokens on all forms
- XSS output escaping
- Prepared SQL statements
- Session timeout handling
- IP-based audit logging
- Rate limiting support

## License

MIT License - see LICENSE file for details

## Support

For issues and feature requests, please visit the project repository.
