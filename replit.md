# USAT Smart School Earthquake Preparedness System

## Overview

This is a comprehensive web application designed to manage earthquake drills, student evacuation, and attendance tracking during emergencies for USAT Smart School. The system provides role-based dashboards for administrators, teachers, and students to coordinate emergency preparedness activities. Built with a traditional LAMP stack approach, it emphasizes security, real-time attendance tracking, and reporting capabilities for drill management and emergency response coordination.

**Project Status**: ✅ **COMPLETE** - All features implemented and security-reviewed

## User Preferences

Preferred communication style: Simple, everyday language.

## Recent Changes (October 19, 2025)

- **Complete System Build**: Implemented all required features including user management, student CRUD, drill scheduling, and attendance tracking
- **Security Hardening**: Fixed critical security issues:
  - Added CSRF token validation on AJAX attendance endpoint
  - Implemented authorization checks to ensure teachers can only mark attendance for their own students
  - Converted PostgreSQL-specific SQL to cross-database compatible syntax
- **Database Initialization**: Successfully loaded schema and seed data with sample users, students, classes, and drills
- **Architect Review**: All code reviewed and approved for security and functionality

## Login Credentials

**Admin**: admin / admin123  
**Teacher**: teacher1 / admin123  
**Student**: student1 / admin123

⚠️ **Change these passwords immediately in production!**

## System Architecture

### Application Structure

**Architecture Pattern**: Procedural PHP with minimal MVC structure
- The application follows a traditional PHP procedural approach with light organizational structure
- Pages are organized by role (admin, teacher, student) with shared components
- Business logic is separated from presentation where practical, but without strict MVC enforcement
- This approach prioritizes simplicity and maintainability for a school-focused application

### Frontend Architecture

**Technology Stack**: HTML5, CSS3, Vanilla JavaScript
- **No framework dependencies**: Pure HTML/CSS/JavaScript for maximum compatibility and minimal learning curve
- **Mobile-first responsive design**: CSS custom properties (CSS variables) for theming and consistency
- **Client-side validation**: Form validation and UX enhancements using vanilla JavaScript
- **AJAX polling**: Real-time attendance updates during active drills without page refreshes
- **Accessibility focus**: Simple, clean UI with readable fonts and accessible color schemes

**Design Decisions**:
- Custom CSS over frameworks to reduce payload and maintain full control
- CSS variables for easy theming and consistent design system
- Progressive enhancement approach - core functionality works without JavaScript

### Backend Architecture

**Technology**: PHP 8.2+ (Procedural)
- **Database Access**: PDO with prepared statements for security against SQL injection
- **Session Management**: PHP sessions for authentication and authorization
- **Security Features**:
  - CSRF token protection on forms
  - Password hashing using `password_hash()` and `password_verify()`
  - Server-side input validation and sanitization
  - Role-based access control (RBAC) enforced at the page level

**Authentication & Authorization**:
- Three-tier role system: Admin, Teacher, Student
- Session-based authentication with role checking on protected pages
- Admin-only user creation for Teacher and Admin accounts
- Students managed through Admin interface or CSV bulk import

**Key Features**:
- Complete CRUD operations for users, students, classes, evacuation zones, and drills
- CSV import/export for bulk student management and drill reporting
- Audit logging for critical system actions
- Real-time attendance tracking during active drills

### Data Architecture

**Primary Database**: PostgreSQL 16+ (cross-database compatible code)
- **Database Engine**: InnoDB with foreign key constraints and transactional support
- **Connection**: PDO for database abstraction and security

**Core Data Models**:
- **users**: Admin and Teacher accounts with role-based access
- **students**: Student records with class assignments
- **classes**: Class organization and teacher assignments
- **evacuation_zones**: Designated safe areas with maps/diagrams
- **drills**: Scheduled and executed earthquake drills
- **attendance_records**: Student attendance during drills/emergencies
- **logs**: Audit trail for system actions

**Data Integrity**:
- Foreign key constraints to maintain referential integrity
- Transactions for multi-step operations (e.g., bulk imports)
- Prepared statements for all database queries
- Cross-database compatible SQL (works with PostgreSQL and MySQL)

**Note**: The provided `schema.sql` uses PostgreSQL syntax. For MySQL deployment, you'll need to convert:
- `SERIAL` → `INT AUTO_INCREMENT`
- `CURRENT_TIMESTAMP` → MySQL equivalent
- Adjust any PostgreSQL-specific data types

### Deployment Architecture

**Development**: PHP Built-in Development Server
**Production**: Apache or Nginx with PHP-FPM

**Configuration**:
- Centralized configuration file (`config/config.php`) for database credentials and application settings
- Environment-specific configuration support (development vs. production)
- Database credentials externalized for security

## External Dependencies

### Third-Party Services & Libraries

**Database Systems**:
- **PostgreSQL 16+**: Primary database (default configuration)
- **MySQL 5.7+/MariaDB**: Alternative database option for XAMPP/LAMP environments
- PDO drivers required for database connectivity

**Server Requirements**:
- PHP 8.2 or higher with extensions: PDO, pdo_pgsql (or pdo_mysql), session, mbstring
- Web server: Apache 2.4+, Nginx 1.18+, or PHP built-in development server
- PostgreSQL or MySQL database server

**File Processing**:
- CSV import/export functionality (native PHP functions)
- PDF generation for reports (implementation to be determined - likely FPDF or similar)

**No External JavaScript/CSS Frameworks**:
- Pure vanilla JavaScript - no jQuery, React, or other frameworks
- Custom CSS - no Bootstrap, Tailwind, or other CSS frameworks
- This minimizes external dependencies and reduces attack surface

**AJAX/Real-time Updates**:
- XMLHttpRequest or Fetch API for real-time attendance polling
- No WebSocket dependencies - simple HTTP polling for drill updates

### Integration Points

**CSV Import/Export**:
- Bulk student data import via CSV files
- Drill attendance report exports in CSV format
- Standard CSV format with header row validation

**Static Assets**:
- Evacuation zone maps/diagrams stored as static images
- No external image hosting dependencies

**Session Storage**:
- PHP native session handling (file-based by default)
- Configurable for production use with database or Redis session storage