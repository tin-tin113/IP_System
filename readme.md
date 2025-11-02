# CHMSU IP Registration and Tracking System

A comprehensive web-based Intellectual Property Registration and Tracking System built for Carlos Hilado Memorial State University using PHP and MySQL.

## 🚀 Features

### ✅ User Management
- User registration and login system
- Email verification simulation
- Role-based access (Admin/Applicant)
- Secure password hashing

### ✅ Application Management
- Submit IP applications (Copyright, Industrial Design, Patent/Utility Model, Trademark)
- File upload support (PDF, DOCX, JPG, PNG)
- Application status tracking
- Real-time notifications

### ✅ Admin Panel
- View and manage all applications
- Update application status
- Add remarks and comments
- Activity logging
- Statistics dashboard

### ✅ Tracking & Notifications
- Status progress tracking
- Activity timeline
- Notification system (simulated emails stored in database)
- Application history

## 🛠️ Installation Instructions

### Prerequisites
- XAMPP (Apache + MySQL + PHP)
- Web browser
- Text editor

### Step-by-Step Installation

#### 1. Setup XAMPP
1. Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Start Apache and MySQL services in XAMPP Control Panel

#### 2. Create Project Directory
1. Navigate to your XAMPP installation directory
2. Go to `htdocs` folder (usually `C:\xampp\htdocs\` on Windows)
3. Create a new folder named `ip-system`

#### 3. Copy Files
Copy all the provided PHP files into the `ip-system` directory with the following structure:

\`\`\`
htdocs/
└── ip-system/
    ├── config.php
    ├── index.php
    ├── login.php
    ├── register.php
    ├── logout.php
    ├── dashboard.php
    ├── submit_application.php
    ├── view_application.php
    ├── admin/
    │   ├── dashboard.php
    │   ├── view_applications.php
    │   └── update_status.php
    ├── assets/
    │   ├── css/
    │   │   └── style.css
    │   └── images/
    │       └── chmsu-logo.png
    ├── uploads/ (create this empty folder)
    └── includes/
        ├── header.php
        └── footer.php
\`\`\`

#### 4. Create Database
1. Open your web browser and go to `http://localhost/phpmyadmin`
2. Click on "Import" tab
3. Choose the `database.sql` file (from the artifacts provided)
4. Click "Go" to execute the SQL script

Alternatively, you can:
1. Create a new database named `chmsu_ip_system`
2. Copy and paste the SQL code from the database.sql artifact into the SQL tab
3. Execute the queries

#### 5. Configure File Permissions
1. Make sure the `uploads/` folder has write permissions
2. On Windows, this is usually automatic
3. On Linux/Mac, run: `chmod 755 uploads/`

#### 6. Add CHMSU Logo (Optional)
1. Find or create a CHMSU logo image
2. Save it as `assets/images/chmsu-logo.png`
3. Recommended size: 200x200 pixels or similar ratio

### 🔐 Default Login Credentials

After installation, you can use these test accounts:

**Administrator Account:**
- Email: `admin@chmsu.edu.ph`
- Password: `admin123`

**Regular User Account:**
- Email: `john.doe@chmsu.edu.ph`
- Password: `user123`

## 🌐 Accessing the System

1. Make sure Apache and MySQL are running in XAMPP
2. Open your web browser
3. Go to: `http://localhost/ip-system/`
4. You should see the CHMSU IP System homepage

## 📁 File Structure Explanation

### Core Files
- **config.php** - Database configuration and helper functions
- **index.php** - Homepage with system overview
- **login.php** - User login page
- **register.php** - User registration page
- **logout.php** - Session cleanup and logout
- **dashboard.php** - User dashboard with applications overview
- **submit_application.php** - Application submission form
- **view_application.php** - Detailed application view

### Admin Files (admin/ folder)
- **dashboard.php** - Admin overview with statistics
- **view_applications.php** - List all applications with filters
- **update_status.php** - Update application status and add remarks

### Includes
- **header.php** - Common header with navigation
- **footer.php** - Common footer
- **style.css** - Custom CSS with CHMSU branding

### Upload Directory
- **uploads/** - Stores uploaded documents (PDF, DOCX, images)

## 🎨 Customization

### Branding Colors
The system uses CHMSU colors defined in CSS:
- Primary Green: `#2E7D32`
- Secondary Green: `#4CAF50`
- Orange Accent: `#FF8F00`
- Light Orange: `#FFB74D`

### Adding More IP Types
To add new IP types, update the enum in the database:
\`\`\`sql
ALTER TABLE applications MODIFY COLUMN ip_type ENUM('Copyright', 'Industrial Design', 'Patent/Utility Model', 'Trademark', 'Your New Type');
\`\`\`

## 🔧 Configuration

### Database Settings
Edit `config.php` to change database connection settings:
\`\`\`php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'chmsu_ip_system');
\`\`\`

### File Upload Settings
Modify upload settings in `config.php`:
\`\`\`php
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_EXTENSIONS', ['pdf', 'docx', 'jpg', 'jpeg', 'png']);
\`\`\`

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Make sure MySQL is running in XAMPP
   - Check database credentials in `config.php`
   - Ensure database exists and tables are created

2. **File Upload Not Working**
   - Check if `uploads/` folder exists and has write permissions
   - Verify PHP upload settings in `php.ini`:
     \`\`\`
     upload_max_filesize = 10M
     post_max_size = 10M
     \`\`\`

3. **Page Not Found (404)**
   - Ensure all files are in the correct directory structure
   - Check that Apache is running
   - Verify the URL: `http://localhost/ip-system/`

4. **Styling Issues**
   - Make sure `assets/css/style.css` exists
   - Check that Bootstrap CDN is accessible
   - Clear browser cache

### Error Logs
Check XAMPP error logs for detailed error information:
- Windows: `xampp/apache/logs/error.log`
- Mac: `/Applications/XAMPP/logs/error_log`

## 📊 Database Structure

### Tables Overview
- **users** - User accounts (applicants and admins)
- **applications** - IP applications submitted by users
- **notifications** - System notifications for users
- **activity_log** - Activity tracking for applications

### Key Relationships
- Applications belong to users (user_id foreign key)
- Notifications belong to users and may reference applications
- Activity logs track changes to applications

## 🔒 Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention using prepared statements
- Input sanitization for all user inputs
- File type validation for uploads
- Session-based authentication
- Role-based access control

## 📈 Future Enhancements

Potential features to add:
- Real email notifications (SMTP integration)
- Advanced search and filtering
- Document version control
- Bulk operations for admins
- API for mobile app integration
- Advanced reporting and analytics
- IP certificate generation

## 🆘 Support

For technical support or questions about the CHMSU IP Registration System:

1. Check the troubleshooting section above
2. Verify all installation steps were followed correctly
3. Check XAMPP error logs for specific error messages
4. Ensure all file permissions are set correctly

## 📄 License

This system is developed specifically for Carlos Hilado Memorial State University for educational and institutional use.

---

**Developed for CHMSU Academic Community**  
*Intellectual Property Registration and Tracking System*
