# Blood Share - Complete Project Analysis & Setup Guide

## 📋 Project Overview

**Blood Share** is a comprehensive **Blood Donation Management System** - a web-based application designed to manage blood donation programs, donors, volunteers, doctors, managers, and events. This is a multi-user role-based system with different interfaces for different user types.

---

## 🛠️ Technologies & Languages Used

### **Backend Technologies:**
- **PHP 7.0+** - Server-side scripting language
  - Used for: Database operations, session management, form processing, authentication
  - Files: All `.php` files throughout the project
  
- **MySQL** - Relational database management system
  - Database Name: `blood_share`
  - Used for: Storing all application data (users, events, requests, etc.)
  
- **MySQLi Extension** - PHP extension for MySQL database connectivity
  - Used in: All `Dbconnection.php` files
  - Method: Object-oriented and procedural MySQLi

### **Frontend Technologies:**
- **HTML5** - Markup language for structure
  - Files: All `.html` files
  - Used for: Page structure, forms, content layout
  
- **CSS3** - Styling language
  - Files: All `.css` files in various folders
  - Used for: Page styling, responsive design, animations
  
- **JavaScript (Vanilla JS)** - Client-side scripting
  - Files: All `.js` files
  - Used for: Interactive features, calendar functionality, navigation menus
  
- **Google Material Icons** - Icon library
  - CDN: `https://fonts.googleapis.com/icon?family=Material+Icons`
  - Used for: UI icons throughout the application

### **Server Requirements:**
- **Apache Web Server** (or Nginx)
- **PHP 7.0 or higher** (recommended: PHP 7.4+)
- **MySQL/MariaDB 5.7+** (or MySQL 8.0+)
- **phpMyAdmin** (optional, for database management)

### **Development Environment:**
- **XAMPP** (recommended) - Includes Apache, MySQL, PHP, phpMyAdmin
- Alternative: WAMP (Windows), MAMP (Mac), LAMP (Linux)

---

## 📁 Project Structure

```
Project/
├── Donor/                    # Public donor interface (not logged in)
│   ├── Home.html            # Landing page
│   ├── Login.html           # Login page
│   ├── Donorsignup.php      # Donor registration
│   ├── Volunteersignup.php  # Volunteer registration
│   ├── Event.php            # View blood donation events
│   ├── Instructions.html    # Donation instructions
│   ├── ContactUs.html        # Contact page
│   ├── AboutUs.html         # About page
│   ├── Calendar.html        # Calendar view
│   ├── Dbconnection.php     # Database connection
│   ├── Vloginsession.php    # Donor/Volunteer login handler
│   ├── Sloginsession.php    # Staff login handler
│   ├── Header and footer/    # Navigation components
│   ├── Image/               # Image assets
│   └── Donor website/       # Alternative donor interface
│
├── Donorlog/                 # Logged-in donor dashboard
│   ├── Home.php             # Donor dashboard home
│   ├── Event.php            # Events for logged-in donors
│   ├── AboutUs.php          # About page
│   ├── Dbconnection.php     # Database connection
│   ├── session.php          # Session management
│   └── [similar structure to Donor/]
│
├── Volunteer/                # Volunteer dashboard
│   ├── Dashboard.php       # Volunteer main dashboard
│   ├── Request.php          # Request management
│   ├── History.html         # Donation history
│   ├── Review.html          # Review page
│   ├── Calendar.html        # Calendar
│   ├── Dbconnection.php     # Database connection
│   └── session.php         # Session management
│
├── Doctor/                   # Doctor dashboard
│   ├── Dashboard.php       # Doctor main dashboard
│   ├── Reg request.php     # Registration requests
│   ├── reqaccept.php       # Request acceptance
│   ├── Calendar.html       # Calendar
│   ├── Dbconnection.php    # Database connection
│   └── session.php         # Session management
│
├── Manager/                  # Manager dashboard
│   ├── Dashboard.php       # Manager main dashboard
│   ├── Requests.php        # Request management
│   ├── Inventory.php       # Inventory management
│   ├── Analysis.html       # Analytics page
│   ├── Calendar.html       # Calendar
│   ├── Dbconnection.php    # Database connection
│   └── session.php         # Session management
│
├── IT Admin/                 # IT Administrator dashboard
│   ├── Dashboard.php       # Admin main dashboard
│   ├── Donor.php           # Donor management
│   ├── Volunteer.php       # Volunteer management
│   ├── Doctor.php          # Doctor management
│   ├── Manager.php         # Manager management
│   ├── Event.php           # Event management
│   ├── AddDonor.php        # Add new donor
│   ├── AddVolunteer.php    # Add new volunteer
│   ├── AddDoctor.php       # Add new doctor
│   ├── AddManager.php      # Add new manager
│   ├── AddEvent.php        # Add new event
│   ├── EditDonor.php       # Edit donor
│   ├── EditVolunteer.php   # Edit volunteer
│   ├── EditDoctor.php      # Edit doctor
│   ├── EditManager.php     # Edit manager
│   ├── EditEvent.php       # Edit event
│   ├── Dbconnection.php    # Database connection
│   └── [various page folders]
│
└── [Documentation files]
```

---

## 🗄️ Database Information

### **Database Name:** `blood_share`

### **Main Database Tables** (inferred from code):

1. **`Donor`** - Approved donor information
   - Fields: Donor_ID, First_Name, Last_Name, NIC, Passcode, Address, DOB, Height, Weight, Gender, Blood_Type, etc.

2. **`Donor_reg_form`** - Donor registration requests (pending approval)
   - Fields: Similar to Donor table, plus A1-A10 (eligibility questions)

3. **`Volunteer`** - Approved volunteer information
   - Fields: Vol_ID, First_Name, Last_Name, NIC, Passcode, etc.

4. **`volunteer_reg_form`** - Volunteer registration requests (pending approval)

5. **`Doctor`** - Doctor information
   - Fields: Doctor_ID, First_Name, Last_Name, Email, Passcode, etc.

6. **`Manager`** - Manager information
   - Fields: Manager_ID, First_Name, Last_Name, Email, Passcode, etc.

7. **`blood_donation_program`** - Blood donation events/programs
   - Fields: Program_ID, Program_name, Description, Location, Start_time, End_time, P_date

8. **`program_req_form`** - Program requests (pending approval)

9. **`approved_program_req_form`** - Approved program requests

10. **`Donor_phone`** - Donor phone numbers (separate table)

11. **`Donor_email`** - Donor email addresses (separate table)

12. **`vol_phone`** - Volunteer phone numbers

13. **`vol_email`** - Volunteer email addresses

---

## 🚀 How to Run This Project in Browser

### **Step 1: Install XAMPP**

1. Download XAMPP from: https://www.apachefriends.org/
2. Install it to the default location: `C:\xampp`
3. XAMPP includes:
   - Apache (web server)
   - MySQL (database server)
   - PHP (scripting language)
   - phpMyAdmin (database management tool)

### **Step 2: Start XAMPP Services**

1. Open **XAMPP Control Panel**
2. Click **"Start"** button for **Apache**
3. Click **"Start"** button for **MySQL**
4. Both should show green "Running" status

### **Step 3: Setup Database**

1. Open phpMyAdmin:
   - Go to: `http://localhost/phpmyadmin`
   - Or click "Admin" button next to MySQL in XAMPP Control Panel

2. Create the database:
   - Click **"New"** in the left sidebar
   - Database name: `blood_share`
   - Collation: `utf8mb4_general_ci` (or `utf8_general_ci`)
   - Click **"Create"**

3. Import database schema (if you have a `.sql` file):
   - Select `blood_share` database
   - Click **"Import"** tab
   - Choose your SQL file
   - Click **"Go"**

   **OR** Create tables manually based on the code structure (see Database Tables section above)

### **Step 4: Configure Database Connection**

All `Dbconnection.php` files are configured with default XAMPP settings:
- **Host:** `localhost`
- **Username:** `root`
- **Password:** `` (empty - default XAMPP)
- **Database:** `blood_share`

**If your MySQL has a password**, you need to update all `Dbconnection.php` files in:
- `Donor/Dbconnection.php`
- `Donorlog/Dbconnection.php`
- `Volunteer/Dbconnection.php`
- `Doctor/Dbconnection.php`
- `Manager/Dbconnection.php`
- `IT Admin/Dbconnection.php`

### **Step 5: Place Project Files**

1. Copy your project folder to XAMPP's htdocs directory:
   - Location: `C:\xampp\htdocs\`
   - Your project should be at: `C:\xampp\htdocs\Project\`
   - Make sure the folder name is exactly `Project`

### **Step 6: Access the Project**

Open your web browser and navigate to:

**Main Entry Points:**
- **Home Page:** `http://localhost/Project/Donor/Home.html`
- **Login Page:** `http://localhost/Project/Donor/Login.html`
- **Sign Up (Donor):** `http://localhost/Project/Donor/Donorsignup.php`
- **Sign Up (Volunteer):** `http://localhost/Project/Donor/Volunteersignup.php`
- **Events:** `http://localhost/Project/Donor/Event.php`

**User Dashboards (after login):**
- **Donor Dashboard:** `http://localhost/Project/Donorlog/Home.php`
- **Volunteer Dashboard:** `http://localhost/Project/Volunteer/Dashboard.php`
- **Doctor Dashboard:** `http://localhost/Project/Doctor/Dashboard.php`
- **Manager Dashboard:** `http://localhost/Project/Manager/Dashboard.php`
- **IT Admin Dashboard:** `http://localhost/Project/IT Admin/Dashboard.php`

---

## 🔐 Authentication & User Roles

### **User Roles:**

1. **Public/Donor (Not logged in)**
   - Can view: Home, Events, Instructions, Contact Us, About Us
   - Can register: As Donor or Volunteer
   - Access: `Donor/` folder

2. **Logged-in Donor**
   - Can view: Personal dashboard, events, calendar
   - Access: `Donorlog/` folder
   - Login via: NIC and password

3. **Volunteer**
   - Can manage: Requests, view history, reviews
   - Access: `Volunteer/` folder
   - Login via: NIC and password

4. **Doctor**
   - Can manage: Registration requests, approve/reject donors
   - Access: `Doctor/` folder
   - Login via: Email and password

5. **Manager**
   - Can manage: Requests, inventory, view analytics
   - Access: `Manager/` folder
   - Login via: Email and password

6. **IT Admin**
   - Full access: CRUD operations for all entities
   - Can manage: Donors, Volunteers, Doctors, Managers, Events
   - Access: `IT Admin/` folder
   - Login via: Email and password

### **Authentication System:**
- **Session-based authentication** using PHP sessions
- **Password hashing** using `password_hash()` and `password_verify()`
- **Prepared statements** for SQL queries (prevents SQL injection)

---

## 🔧 Fixed Issues

### ✅ **Image Path Issues:**
- **Problem:** Image paths used Windows backslashes (`\`) instead of forward slashes (`/`)
- **Fixed:** Changed all `Image\` to `Image/` in HTML files
- **Fixed:** Changed absolute paths like `C:\Users\...` to relative paths `../Image/`

### ✅ **Duplicate Script Tags:**
- **Problem:** Duplicate `<script>` tags in `Donorlog/Home.php`
- **Fixed:** Removed duplicate script tag

### ✅ **Database Connection:**
- All `Dbconnection.php` files are properly configured
- Using standard MySQLi connection method

---

## 📝 Important Notes

### **File Paths:**
- ✅ Use forward slashes `/` in HTML/CSS/JS (works on all platforms)
- ✅ Image paths are now fixed to use relative paths
- ✅ PHP includes use forward slashes (works on Windows too)

### **Session Management:**
- Sessions are used for user authentication
- Each module has its own `session.php` file
- Sessions are checked on protected pages

### **Security Features:**
- ✅ Passwords are hashed using `password_hash()`
- ✅ Password verification using `password_verify()`
- ✅ Prepared statements used for SQL queries
- ✅ Input sanitization using `htmlspecialchars()`

### **Database Credentials:**
- Default XAMPP: username `root`, password empty
- If you set a MySQL password, update all `Dbconnection.php` files

---

## 🎯 Key Features

1. **Multi-role System:** Different interfaces for different user types
2. **Registration System:** Separate registration for donors and volunteers
3. **Event Management:** View and manage blood donation events
4. **Request Management:** Doctors can approve/reject registration requests
5. **Dashboard Analytics:** View statistics (donors, volunteers, events count)
6. **Calendar Integration:** Calendar view for events
7. **Session Management:** Secure login/logout functionality
8. **CRUD Operations:** Full Create, Read, Update, Delete for admin users

---

## 🐛 Troubleshooting

### **Issue: "Failed to connect" database error**
- **Solution:** 
  - Make sure MySQL is running in XAMPP Control Panel
  - Check database name is `blood_share`
  - Verify username/password in `Dbconnection.php` files

### **Issue: Page not found (404)**
- **Solution:**
  - Check file path in URL
  - Ensure project is in `C:\xampp\htdocs\Project\`
  - Check file names match exactly (case-sensitive on some servers)

### **Issue: CSS/Images not loading**
- **Solution:**
  - Check file paths in HTML (should use forward slashes `/`)
  - Ensure image files exist in specified directories
  - Check browser console for 404 errors

### **Issue: PHP code showing as text**
- **Solution:**
  - Make sure Apache is running
  - Access files via `http://localhost/` not `file:///`
  - Check PHP is installed and enabled in XAMPP

### **Issue: Session not working**
- **Solution:**
  - Make sure `session_start()` is called before any output
  - Check PHP session configuration
  - Clear browser cookies and try again

### **Issue: Login not redirecting**
- **Solution:**
  - Check database has user records
  - Verify password hashing matches
  - Check session files are being created

---

## 📚 Next Steps for Rebuilding

Since you want to rebuild this project:

1. **Keep the same structure** - All modules and folders
2. **Use the same technologies** - PHP, MySQL, HTML, CSS, JavaScript
3. **Maintain database schema** - Keep table names and structure
4. **Preserve user roles** - Donor, Volunteer, Doctor, Manager, IT Admin
5. **Keep authentication system** - Session-based login

### **You can modernize:**
- ✅ Add better error handling
- ✅ Improve UI/UX design
- ✅ Add input validation (client-side and server-side)
- ✅ Enhance security features
- ✅ Add responsive design improvements
- ✅ Add loading indicators
- ✅ Improve form validation
- ✅ Add password strength requirements
- ✅ Add email verification
- ✅ Add password reset functionality

---

## 🔄 Development Workflow

1. **Start XAMPP** (Apache + MySQL)
2. **Make code changes** in your project files
3. **Refresh browser** to see changes
4. **Check browser console** for JavaScript errors
5. **Check PHP errors** in XAMPP error logs (if any)
6. **Test database operations** through phpMyAdmin

---

## 📞 Support & Resources

- **XAMPP Documentation:** https://www.apachefriends.org/docs/
- **PHP Documentation:** https://www.php.net/docs.php
- **MySQL Documentation:** https://dev.mysql.com/doc/
- **Material Icons:** https://fonts.google.com/icons

---

**Good luck with your project! 🩸**

*This is a comprehensive blood donation management system built with PHP, MySQL, HTML, CSS, and JavaScript. All image paths have been fixed, and the project is ready to run on XAMPP.*

