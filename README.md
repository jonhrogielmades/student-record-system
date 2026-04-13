# Student Record System

A functional, database-driven web application built with PHP and MySQL for managing student records.

## Features

✅ **Secure Login System** - Users must authenticate with username and password using PHP Sessions  
✅ **Create New Records** - Add new students using an HTML form with HTTP POST method  
✅ **Read Data** - Display all student records dynamically in an HTML table  
✅ **Update Records** - Edit existing student information  
✅ **Delete Records** - Remove student records from the database  
✅ **Responsive Design** - Works on desktop, tablet, and mobile devices  

## System Requirements

- PHP 7.0+
- MySQL 5.7+
- Laragon (or any local server like XAMPP, WAMP, MAMP)
- Modern Web Browser

## Installation & Setup

### Step 1: Copy Files to Server
Copy all files to your Laragon WWW folder:
```
c:\laragon\www\student-record-system\
```

### Step 2: Create Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create new database named `school_db`
3. Run the SQL queries from `database_setup.sql`:
   - Right-click on `school_db` → Import
   - Select `database_setup.sql` file
   - Click Go

Or import via SQL tab:
- Copy content from `database_setup.sql`
- Paste in phpMyAdmin SQL tab
- Click Execute

### Step 3: Access the Application
Open your browser and navigate to:
```
http://localhost/student-record-system/
```

## Default Login Credentials

- **Username:** admin
- **Password:** password123

## File Structure

```
student-record-system/
├── login.php              # Secure login page
├── dashboard.php          # Main dashboard with CRUD operations
├── logout.php             # Logout functionality
├── config.php             # Database configuration
├── database_setup.sql     # Database creation script
├── style.css              # Styling
└── README.md              # This file
```

## Database Schema

### users Table
- `id` - User ID (Primary Key)
- `username` - Unique username
- `password` - Hashed password (SHA256)
- `email` - User email
- `created_at` - Account creation timestamp

### students Table
- `id` - Student ID (Primary Key)
- `name` - Student name
- `email` - Student email
- `course` - Course name
- `created_at` - Record creation timestamp
- `updated_at` - Last update timestamp

## Features in Detail

### 1. Secure Login
- Uses PHP Sessions for authentication
- Passwords are hashed using SHA256
- Session validation on dashboard

### 2. Dashboard
- Displays all student records in a table
- Form to add new students
- Edit student information
- Delete student records
- Welcome message with username
- Logout button

### 3. CRUD Operations

**Create (Add):**
- Fill the form with student details
- Click "Add Student" button
- Automatic redirect to updated table

**Read:**
- All students displayed in dynamic table
- Shows ID, Name, Email, Course
- Ordered by latest records first

**Update (Edit):**
- Click "Edit" button next to student
- Form auto-fills with current data
- Modify details and click "Update Student"

**Delete:**
- Click "Delete" button
- Confirmation dialog appears
- Record removed from database

## Security Features

✅ SQL Injection Prevention - Using `real_escape_string()`  
✅ Session Management - User state stored in server session  
✅ Password Hashing - SHA256 hashing for passwords  
✅ XSS Prevention - Using `htmlspecialchars()` for output  
✅ Logout Functionality - Session destruction  

## Troubleshooting

### "Connection failed" Error
- Check MySQL server is running in Laragon
- Verify database credentials in `config.php`
- Default: Host=localhost, User=root, Pass=""

### "Database does not exist" Error
- Run the `database_setup.sql` file
- Check if `school_db` is created in phpMyAdmin

### "Blank Page" Error
- Enable PHP error reporting in `config.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```

### Session Issues
- Clear browser cookies
- Ensure cookies are enabled
- Check PHP session save path has write permissions

## Future Enhancements

- User registration feature
- Password reset functionality
- Search and filter students
- Export to CSV/PDF
- Email notifications
- Admin user management
- Student photos
- Attendance tracking
- Grade management

## License

This project is free to use and modify for educational purposes.

## Support

For issues or questions, refer to the code comments in each PHP file.

---

**Created:** April 2026  
**Version:** 1.0
