# QR Code Attendance System

A modern PHP-based attendance tracking system using QR codes for educational institutions.

## Features

- **Role-based Authentication**: Admin, Professor, and Student roles
- **QR Code Generation**: Automatic QR code generation for sessions
- **Real-time Attendance**: Live attendance tracking
- **Session Management**: Create and manage class sessions
- **Attendance History**: Comprehensive attendance reports
- **Mobile Responsive**: Works on all devices
- **Modern UI**: Clean, intuitive interface with Tailwind CSS

## Installation

### Step 1: Database Setup

Import the database schema:

```bash
mysql -u root -p < database_setup.sql
```

Or copy and paste contents of `database_setup.sql` in your MySQL client.

### Step 2: Configure Application

1. Ensure your XAMPP/WAMP server is running
2. Place files in your web directory (htdocs/www)
3. Update `config.php` if needed (default settings work for XAMPP)

### Step 3: Test System

1. Open your browser and go to: `http://localhost/chahra/`
2. You'll be redirected to login page
3. Test with these credentials:

**Admin Account:**

- Username: `admin`
- Password: `Admin@123`

**Professor Accounts:**

- Username: `prof_john`
- Password: `password123`

**Student Accounts:**

- Username: `imad_hmd`
- Password: `password123`

## File Structure

```
chahra/
├── database_setup.sql          # Complete database setup
├── config.php                  # Database configuration
├── index.php                   # Entry point (redirects to login)
├── login.php                   # Login page
├── logout.php                  # Logout handler
├── dashboard.php               # Admin dashboard
├── professor_dashboard.php     # Professor interface
├── student_dashboard.php       # Student interface
├── create_session.php          # AJAX: Create new session
├── mark_attendance.php         # AJAX: Mark attendance
├── mark_attendance_by_token.php # QR code landing page
├── mark_attendance_token.php   # Token-based attendance
├── qr_code.php                 # Display QR code
├── session_details.php         # View session details
├── scan.php                     # QR scanner interface
├── style.css                   # Custom styles
└── php/                        # Helper files
    ├── config.php
    ├── footer.php
    └── scan_handler.php
```

## How It Works

### For Professors:

1. Login with professor credentials
2. Create new class sessions with expiration times
3. Generate QR codes for students to scan
4. View real-time attendance statistics
5. Mark absent students manually

### For Students:

1. Login with student credentials
2. Scan QR codes or enter tokens manually
3. View attendance history
4. See available active sessions

### For Admins:

1. Login with admin credentials
2. View system statistics
3. Manage users and sessions
4. Monitor attendance patterns

## Database Schema

### Tables:

- **users**: Authentication and role management
- **sessions**: Class sessions with QR tokens
- **attendance**: Student attendance records

### Views:

- **session_attendance_summary**: Session statistics
- **student_attendance_history**: Student attendance records

## Security Features

- Password hashing with bcrypt
- Session management
- SQL injection prevention
- XSS protection
- Role-based access control

## Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Mobile Support

The system is fully responsive and works on:

- iOS Safari 12+
- Chrome Mobile 60+
- Samsung Internet 8+

## Troubleshooting

### Login Issues:

1. Check database connection
2. Ensure `database_setup.sql` was executed
3. Check XAMPP services are running

### QR Code Issues:

1. Ensure QR code library loads properly
2. Check session expiration times
3. Verify tokens are unique

### Database Issues:

1. Check MySQL service is running
2. Verify database name: `chahra_db`
3. Check user permissions

## Demo Credentials

**Admin:**

- Username: `admin`
- Password: `Admin@123`

**Professor:**

- Username: `prof_john`
- Password: `password123`

**Student:**

- Username: `imad_hmd`
- Password: `password123`

## Support

For issues and questions:

1. Check the troubleshooting section
2. Verify all files are present and permissions are correct
3. Ensure database setup was completed successfully

---

**Note**: This system is for demonstration purposes. In production, ensure:

- HTTPS is enabled
- Strong password policies
- Regular database backups
- Security audits
