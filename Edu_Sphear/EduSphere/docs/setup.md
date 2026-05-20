# EduSphere ERP Setup Guide

## System Requirements

### Server
- **Web Server:** Apache 2.4+ (with mod_rewrite) or Nginx
- **PHP:** 8.0 or higher
- **Database:** MySQL 5.7+ or MariaDB 10.3+
- **OS:** Linux (recommended), Windows Server, or macOS

### Required PHP Extensions
- PDO & PDO_MySQL
- mysqli
- gd
- mbstring
- json
- fileinfo
- openssl
- curl
- xml
- zip
- intl (recommended)
- bcmath (recommended)

### Browser Support
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

### Recommended Server Configuration
| Setting | Recommended | Minimum |
|---------|-------------|---------|
| memory_limit | 256M | 128M |
| upload_max_filesize | 100M | 50M |
| post_max_size | 100M | 50M |
| max_execution_time | 300 | 180 |
| max_input_time | 300 | 180 |
| allow_url_fopen | On | On |

## Installation Methods

### Method 1: Web Installer (Recommended)

1. **Upload files.** Upload the entire `EduSphere` directory to your web server's document root.

2. **Set permissions.** Ensure the following directories are writable by the web server:
   ```bash
   chmod -R 775 storage/uploads/
   chmod -R 775 storage/logs/
   chmod -R 775 storage/temp/
   chmod -R 775 storage/backups/
   chmod -R 775 config/
   ```

3. **Create database.** Create a MySQL database for EduSphere:
   ```sql
   CREATE DATABASE edusphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'edusphere'@'localhost' IDENTIFIED BY 'your_strong_password';
   GRANT ALL PRIVILEGES ON edusphere.* TO 'edusphere'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. **Run the installer.** Navigate to `https://your-domain.com/install/` in your browser.

5. **Follow the steps:**
   - Welcome screen
   - License agreement
   - Environment check (PHP version, extensions, permissions)
   - Database configuration (host, port, database name, username, password)
   - Admin account setup (email, password)
   - School information (name, address, contact details)
   - Installation progress (database migration & seeding)
   - Completion (shows admin credentials, option to delete install directory)

6. **Post-installation.** Delete the `install/` directory or restrict access via `.htaccess`.

### Method 2: Manual Installation

1. **Upload & prepare directories** (same as steps 1-2 above).

2. **Import the database schema.**
   ```bash
   mysql -u root -p edusphere < database/schema.sql
   ```

3. **Configure database connection.** Edit `config/database.php`:
   ```php
   'host' => 'localhost',
   'port' => 3306,
   'database' => 'edusphere',
   'username' => 'edusphere',
   'password' => 'your_strong_password',
   'charset' => 'utf8mb4',
   ```

4. **Configure application settings.** Edit `config/app.php`:
   ```php
   'url' => 'https://your-domain.com',
   'name' => 'EduSphere ERP',
   'env' => 'production',
   'debug' => false,
   ```

5. **Run database migrations.**
   ```bash
   php bin/migrate.php
   ```

6. **Seed the database.**
   ```bash
   php bin/seed.php
   ```

7. **Create admin user.**
   ```bash
   php bin/create-admin.php --email=admin@school.com --password=securepassword
   ```

8. **Set up cron jobs** (see below).

9. **Secure the installation.**
   - Delete `install/` directory
   - Set appropriate file permissions (config/ should be 755, not 777)
   - Enable HTTPS

## Post-Installation Configuration

### Application Settings (via Admin Panel)
Navigate to Settings > General:
- **School Name:** Display name for the institution
- **School Email:** Primary contact email
- **School Phone:** Contact phone number
- **Address:** Physical address
- **Timezone:** Set to your local timezone
- **Date Format:** Choose preferred format (Y-m-d, d/m/Y, etc.)
- **Currency:** Set the default currency for fees (USD, INR, etc.)
- **Academic Year:** Set the current academic year
- **Language:** Default system language

### Email Configuration (Settings > SMTP)
| Field | Description |
|-------|-------------|
| Mail Driver | smtp (recommended), sendmail, or mail |
| SMTP Host | e.g., smtp.gmail.com |
| SMTP Port | 587 (TLS) or 465 (SSL) |
| Encryption | tls or ssl |
| Username | SMTP account email |
| Password | SMTP account password |
| From Address | Sender email address |
| From Name | Sender display name |

### Payment Gateway Configuration
1. Go to Settings > Payment
2. Select payment gateway (Razorpay, Stripe, PayPal, Instamojo)
3. Enter API keys (Key ID, Secret Key)
4. Configure webhook URL in your payment gateway dashboard:
   `https://your-domain.com/api/webhooks/payment`

## Cron Job Setup

EduSphere requires several scheduled tasks. Add the following entry to your server's crontab:

```bash
# Run every minute
* * * * * php /path/to/EduSphere/cron.php >> /path/to/EduSphere/storage/logs/cron.log 2>&1
```

### What the cron does:
| Task | Frequency | Description |
|------|-----------|-------------|
| Scheduled Backups | Daily | Creates database and file backups |
| Fee Due Reminders | Daily | Sends email/SMS for upcoming/past-due fees |
| Audit Log Cleanup | Weekly | Removes audit logs older than configurable retention period |
| Pending Notifications | Every minute | Sends queued email/SMS notifications |
| Academic Year Status | Daily | Updates academic year status (active/inactive) |
| Exam Status Updates | Hourly | Updates exam status based on dates |

### Verify Cron is Running
Check the cron log:
```bash
tail -f /path/to/EduSphere/storage/logs/cron.log
```

## Backup Configuration

### Automated Backups (via Settings > Backup)
1. Go to Settings > Backup
2. Configure:
   - **Backup Frequency:** Daily / Weekly / Monthly
   - **Backup Time:** Scheduled time (e.g., 02:00 AM)
   - **Retention Period:** Number of days to keep backups
   - **Include Files:** Whether to include uploaded files in backup
   - **Backup Destination:** Local, Dropbox, Google Drive, or S3

### Manual Backup
```bash
php bin/backup.php --type=full
```
Options: `--type=full` (database + files), `--type=database`, `--type=files`

### Restore from Backup
```bash
php bin/restore.php --file=backup_2024_01_15_020000.zip
```

## Security Recommendations

1. **Use HTTPS** - Enforce SSL across the entire site
2. **Delete install directory** - Remove `install/` after setup
3. **Strong passwords** - Enforce minimum password requirements
4. **Regular updates** - Keep EduSphere and its dependencies updated
5. **File permissions** - Config directory should be readable only by the web server user
6. **Audit logging** - Enable audit logs in Settings > Security
7. **IP whitelisting** - Restrict admin panel access by IP if possible
8. **Two-factor authentication** - Enable 2FA for admin accounts
9. **Rate limiting** - Enabled by default on API endpoints
10. **Database backups** - Regularly back up to an offsite location

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Blank page after install | Check `storage/logs/` for error logs; enable debug mode in `config/app.php` |
| 500 Internal Server Error | Check web server error logs; ensure `.htaccess` is enabled |
| Database connection error | Verify credentials in `config/database.php`; ensure MySQL is running |
| Upload fails | Check `upload_max_filesize` in `php.ini`; verify upload directory permissions |
| Email not sending | Verify SMTP settings; check if port 587/465 is open on firewall |
| mod_rewrite not working | Enable `RewriteEngine` in Apache; check `AllowOverride All` in VirtualHost |
| Cron tasks not running | Verify PHP CLI path; check cron syntax; ensure cron.php is executable |
