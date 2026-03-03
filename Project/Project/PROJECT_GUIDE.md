# Blood Share - Project Guide

## 📋 Project Overview

This is a **Blood Donation Management System** called "Blood Share". It's a web-based application that manages blood donation programs, donors, volunteers, doctors, managers, and events.

## 🛠️ Technologies & Languages Used

### Backend:
- **PHP** (Server-side scripting)
- **MySQL** (Database - database name: `blood_share`)
- **MySQLi** (PHP extension for MySQL database connectivity)

### Frontend:
- **HTML5** (Structure)
- **CSS3** (Styling)
- **JavaScript** (Client-side interactivity)
- **Material Icons** (Google Fonts Icons)

### Server Requirements:
- **Apache** or **Nginx** web server
- **PHP** (version 7.0 or higher recommended)
- **MySQL/MariaDB** database server
- **phpMyAdmin** (optional, for database management)

## 📁 Project Structure

The project is organized into multiple modules based on user roles:

```
Project/
├── Donor/              # Public donor interface (registration, login)
├── Donorlog/           # Logged-in donor dashboard
├── Volunteer/          # Volunteer dashboard
├── Doctor/             # Doctor dashboard
├── Manager/            # Manager dashboard
├── IT Admin/           # IT Administrator dashboard
```

### Key Components:
- **Dbconnection.php** - Database connection file (in each module)
- **session.php** - Session management
- **Header and footer/** - Navigation and styling
- **Calendar page/** - Calendar functionality
- **Dashboard/** - Dashboard pages
- **Image/** - Image assets

## 🗄️ Database Information

**Database Name:** `blood_share`

### Main Tables (inferred from code):
- `Donor` - Donor information
- `Donor_reg_form` - Donor registration requests
- `Volunteer` - Volunteer information
- `volunteer_reg_form` - Volunteer registration requests
- `Doctor` - Doctor information
- `Manager` - Manager information
- `blood_donation_program` - Blood donation events/programs
- `program_req_form` - Program requests
- `approved_program_req_form` - Approved program requests
- `Donor_phone`, `Donor_email` - Donor contact details
- `vol_phone`, `vol_email` - Volunteer contact details

## 🚀 How to Run This Project in Browser

### Step 1: Install Required Software

1. **Install XAMPP** (recommended) or WAMP/MAMP:
   - Download from: https://www.apachefriends.org/
   - XAMPP includes: Apache, MySQL, PHP, phpMyAdmin
   - Install it to `C:\xampp` (default location)

### Step 2: Setup Database

1. **Start XAMPP Control Panel**
2. **Start Apache and MySQL services** (click "Start" buttons)
3. **Open phpMyAdmin**:
   - Go to: http://localhost/phpmyadmin
   - Click "New" to create a database
   - Database name: `blood_share`
   - Collation: `utf8mb4_general_ci`
   - Click "Create"

4. **Import Database Schema** (if you have a .sql file):
   - Select `blood_share` database
   - Click "Import" tab
   - Choose your SQL file and click "Go"

   **OR** Create tables manually based on the INSERT statements in your PHP files.

### Step 3: Configure Database Connection

All `Dbconnection.php` files are already configured with:
- Host: `localhost`
- Username: `root`
- Password: `` (empty - default XAMPP)
- Database: `blood_share`

**If your MySQL has a password**, update all `Dbconnection.php` files in:
- `Donor/Dbconnection.php`
- `Donorlog/Dbconnection.php`
- `Volunteer/Dbconnection.php`
- `Doctor/Dbconnection.php`
- `Manager/Dbconnection.php`
- `IT Admin/Dbconnection.php`

### Step 4: Place Project Files

1. **Copy your project folder** to XAMPP's htdocs directory:
   - Location: `C:\xampp\htdocs\`
   - Your project should be at: `C:\xampp\htdocs\Project\`

### Step 5: Access the Project

1. **Open your web browser**
2. **Navigate to:**
   ```
   http://localhost/Project/Donor/Home.html
   ```
   
   Or start from the login page:
   ```
   http://localhost/Project/Donor/Login.html
   ```

### Step 6: Test the Application

1. **Home Page**: `http://localhost/Project/Donor/Home.html`
2. **Login Page**: `http://localhost/Project/Donor/Login.html`
3. **Sign Up**: `http://localhost/Project/Donor/Donorsignup.php`
4. **Events**: `http://localhost/Project/Donor/Event.php`

## 🔧 Fixed Issues

✅ **Fixed syntax error** in `IT Admin/Dbconnection.php`:
   - Changed: `mysqli_connect($hostname, username: $username, ...)`
   - To: `mysqli_connect($hostname, $username, ...)`

## 📝 Important Notes

### Database Connection:
- All modules use the same database: `blood_share`
- Default MySQL credentials (XAMPP): username `root`, password empty
- If you have a password, update all `Dbconnection.php` files

### File Paths:
- Use forward slashes `/` in PHP includes (works on Windows too)
- Image paths use backslashes `\` - may need adjustment for web server

### Session Management:
- Sessions are used for user authentication
- Check `session.php` files in each module

### Security Considerations:
- Passwords are hashed using `password_hash()` and verified with `password_verify()`
- Prepared statements are used for SQL queries (good practice!)

## 🎯 User Roles & Access Points

1. **Public/Donor** (Not logged in):
   - `Donor/Home.html` - Home page
   - `Donor/Login.html` - Login
   - `Donor/Donorsignup.php` - Donor registration
   - `Donor/Volunteersignup.php` - Volunteer registration
   - `Donor/Event.php` - View events

2. **Logged-in Donor**:
   - `Donorlog/Home.php` - Donor dashboard

3. **Volunteer**:
   - `Volunteer/Dashboard.php` - Volunteer dashboard

4. **Doctor**:
   - `Doctor/Dashboard.php` - Doctor dashboard

5. **Manager**:
   - `Manager/Dashboard.php` - Manager dashboard

6. **IT Admin**:
   - `IT Admin/Dashboard.php` - Admin dashboard

## 🐛 Troubleshooting

### Issue: "Failed to connect" database error
- **Solution**: Make sure MySQL is running in XAMPP Control Panel
- Check database name is `blood_share`
- Verify username/password in `Dbconnection.php`

### Issue: Page not found (404)
- **Solution**: Check file path in URL
- Ensure project is in `C:\xampp\htdocs\Project\`
- Check file names match exactly (case-sensitive on some servers)

### Issue: CSS/Images not loading
- **Solution**: Check file paths in HTML (use relative paths)
- Ensure image files exist in specified directories

### Issue: PHP code showing as text
- **Solution**: Make sure Apache is running
- Access files via `http://localhost/` not `file:///`

## 📚 Next Steps

1. **Create the database schema** (if not already done)
2. **Test all user registration flows**
3. **Test login functionality for each user role**
4. **Add sample data** to test the application
5. **Review and test all CRUD operations**

## 🔄 Rebuilding the Project

Since you want to rebuild this project:

1. **Keep the same structure** - All modules and folders
2. **Use the same technologies** - PHP, MySQL, HTML, CSS, JavaScript
3. **Maintain database schema** - Keep table names and structure
4. **Preserve user roles** - Donor, Volunteer, Doctor, Manager, IT Admin
5. **Keep authentication system** - Session-based login

You can modernize:
- Add better error handling
- Improve UI/UX
- Add input validation
- Enhance security features
- Add responsive design improvements

---

**Good luck with your project! 🩸**

