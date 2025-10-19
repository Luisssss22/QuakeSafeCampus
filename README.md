# USAT Smart School Earthquake Preparedness System

A comprehensive web application for managing earthquake drills, student evacuation, and attendance tracking during emergencies.

## Features

- **Role-Based Access Control**: Admin, Teacher, and Student dashboards
- **Real-Time Attendance Tracking**: AJAX-powered attendance marking during active drills
- **Complete CRUD Operations**: Manage users, students, classes, evacuation zones, and drills
- **CSV Import/Export**: Bulk student uploads and drill report exports
- **Security**: CSRF protection, password hashing, prepared statements, input validation
- **Responsive Design**: Mobile-first CSS layout for all devices
- **Audit Logging**: Track all critical system actions

## Technology Stack

- **Backend**: PHP 8.2 (procedural with minimal MVC structure)
- **Database**: PostgreSQL (compatible with MySQL/MariaDB)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Server**: PHP Built-in Development Server (Apache/Nginx for production)

## Installation

### Requirements

- PHP 8.2 or higher
- PostgreSQL 16+ (or MySQL 5.7+)
- Web server (Apache, Nginx, or PHP built-in server)

### Setup Instructions

1. **Clone or download this project**

2. **Database Configuration**

   Edit `config/config.php` and update database credentials:

   ```php
   // For PostgreSQL (default)
   define('DB_HOST', 'your_host');
   define('DB_PORT', '5432');
   define('DB_NAME', 'your_database');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   
   // For MySQL/XAMPP, use:
   // define('DB_HOST', 'localhost');
   // define('DB_PORT', '3306');
   // define('DB_NAME', 'usat_school');
   // define('DB_USER', 'root');
   // define('DB_PASS', '');
   ```

3. **Initialize Database**

   **For PostgreSQL:**
   ```bash
   psql -U your_username -d your_database -f sql/schema.sql
   psql -U your_username -d your_database -f sql/seed.sql
   ```

   **For MySQL/XAMPP:**
   ```bash
   mysql -u root -p your_database < sql/schema.sql
   mysql -u root -p your_database < sql/seed.sql
   ```

   Note: For MySQL, you'll need to convert the schema from PostgreSQL syntax:
   - Change `SERIAL` to `INT AUTO_INCREMENT`
   - Change `CURRENT_TIMESTAMP` functions as needed
   - Adjust data types accordingly

4. **File Permissions**

   Ensure the `uploads/` directory is writable:
   ```bash
   chmod 755 uploads/
   ```

5. **Run the Application**

   **Development Server:**
   ```bash
   cd public
   php -S localhost:5000
   ```

   **Apache/Nginx:**
   - Point document root to the `public/` directory
   - Ensure `.htaccess` or equivalent configuration is set up
   - Enable PHP module

6. **Access the Application**

   Open your browser and navigate to:
   - Development: `http://localhost:5000`
   - Production: Your configured domain

## Default Login Credentials

### Admin Account
- **Username**: admin
- **Password**: admin123

### Teacher Account
- **Username**: teacher1
- **Password**: admin123

### Student Account
- **Username**: student1
- **Password**: admin123

**⚠️ IMPORTANT**: Change these passwords immediately after first login in production!

## Usage Guide

### Admin Functions

1. **User Management**
   - Navigate to "Manage Users"
   - Create admin and teacher accounts
   - Only admins can create users

2. **Student Management**
   - Go to "Manage Students"
   - Add students manually or via CSV import
   - CSV Format: `student_id, first_name, last_name, email, grade_level, guardian_name, guardian_phone, medical_notes, class_id`
   - Example CSV:
     ```
     2024-011,John,Doe,john@example.com,8,Jane Doe,09171234567,,2
     ```

3. **Class Management**
   - Create classes and assign teachers
   - Assign evacuation zones to classes
   - Students in the class inherit the evacuation zone

4. **Evacuation Zones**
   - Define assembly areas with capacity limits
   - Assign zones to classes

5. **Drill Management**
   - Schedule drills (earthquake, fire, flood, general)
   - Activate drills to start attendance tracking
   - View real-time status during active drills
   - Generate reports and export to CSV

### Teacher Functions

1. **View Classes**
   - See all assigned classes
   - View student lists

2. **Mark Attendance**
   - When a drill is active, click "Take Attendance"
   - Mark each student as: Safe, Unaccounted, or Injured
   - Real-time updates visible to admins

3. **Monitor Drills**
   - View active and upcoming drills
   - See unaccounted students from your classes

### Student Functions

1. **View Profile**
   - See personal information
   - View assigned class and evacuation zone

2. **Evacuation Instructions**
   - Know your designated evacuation zone
   - Review safety procedures

3. **Attendance History**
   - View your participation in past drills

## Project Structure

```
.
├── app/
│   ├── controllers/      # Authentication and business logic
│   ├── helpers/          # Security and utility functions
│   ├── models/           # Database models (User, Student, Drill, etc.)
│   └── views/            # View templates
│       ├── layouts/      # Header and footer templates
│       ├── admin/        # Admin views
│       ├── teacher/      # Teacher views
│       └── student/      # Student views
├── config/
│   ├── config.php        # Application configuration
│   └── database.php      # Database connection
├── public/               # Web root directory
│   ├── admin/            # Admin pages
│   ├── teacher/          # Teacher pages
│   ├── student/          # Student pages
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   ├── index.php         # Main entry point
│   └── login.php         # Login page
├── sql/
│   ├── schema.sql        # Database schema
│   └── seed.sql          # Sample data
└── uploads/              # File uploads directory
```

## Security Features

- **Password Hashing**: Using PHP's `password_hash()` with bcrypt
- **CSRF Protection**: Token validation on all forms
- **SQL Injection Prevention**: PDO prepared statements throughout
- **Input Validation**: Server-side validation and sanitization
- **Session Management**: Secure sessions with timeout and regeneration
- **Access Control**: Role-based authorization on all protected pages

## CSV Import Format

**Students CSV:**
```
student_id,first_name,last_name,email,grade_level,guardian_name,guardian_phone,medical_notes,class_id
2024-011,Maria,Santos,maria@example.com,7,Rosa Santos,09171234567,None,1
2024-012,Pedro,Cruz,pedro@example.com,8,Carmen Cruz,09181234567,Asthma,2
```

## Troubleshooting

### Database Connection Errors
- Verify database credentials in `config/config.php`
- Ensure PostgreSQL/MySQL service is running
- Check firewall rules for database port

### Permission Errors
- Ensure `uploads/` directory is writable
- Check file ownership and permissions

### Session Errors
- Verify PHP session directory is writable
- Check `session.save_path` in php.ini

### Login Issues
- Verify users exist in database
- Check password hash in database matches format

## Production Deployment

1. **Database**: Use production database credentials
2. **Error Reporting**: Set `display_errors = 0` in php.ini
3. **HTTPS**: Enable SSL/TLS for secure connections
4. **Passwords**: Change all default passwords
5. **File Permissions**: Restrict access appropriately
6. **Backups**: Implement regular database backups

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Mobile)

## License

This project is developed for USAT Smart School. All rights reserved.

## Support

For issues or questions, contact your system administrator.

---

**Built with ❤️ for USAT Smart School**
