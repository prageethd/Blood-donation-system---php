# Quick Setup Instructions - Blood Share Project

## 🚀 Quick Start (5 Steps)

### 1. Install XAMPP
- Download: https://www.apachefriends.org/
- Install to: `C:\xampp`

### 2. Start Services
- Open XAMPP Control Panel
- Click "Start" for **Apache** and **MySQL**

-Step 1: Run XAMPP as Administrator

-Close XAMPP

-Right click → Run as Administrator

-(Your log even says you are not running as admin)

-Step 2: Check What is Using Port 3306

-Press Windows + R

-Type:

-services.msc

-Look for something like:

-MySQL

-MySQL80

-MariaDB

-If you see something like:

-MySQL

-MySQL Server 8.0

-MariaDB

- Right click → Stop

-Then try starting MySQL in XAMPP again.

### 3. Create Database
- Go to: http://localhost/phpmyadmin
- Create database: `blood_share`
- (Import SQL file if available, or create tables manually)

### 4. Copy Project
- Copy project folder to: `C:\xampp\htdocs\Project\`

### 5. Open in Browser
- Go to: `http://localhost/Project/Donor/Home.html`

---

## 📋 Technologies Used

| Technology | Purpose |
|------------|---------|
| **PHP** | Backend server-side scripting |
| **MySQL** | Database (name: `blood_share`) |
| **HTML** | Frontend structure |
| **CSS** | Styling |
| **JavaScript** | Client-side interactivity |
| **Material Icons** | UI icons |

---

## 🔑 Database Credentials

- **Host:** localhost
- **Username:** root
- **Password:** (empty - default XAMPP)
- **Database:** blood_share

---

## 📁 Main Entry Points

- **Home:** `http://localhost/Project/Donor/Home.html`
- **Login:** `http://localhost/Project/Donor/Login.html`
- **Sign Up:** `http://localhost/Project/Donor/Donorsignup.php`
- **Events:** `http://localhost/Project/Donor/Event.php`

---

## 🎯 User Roles

1. **Donor** - Public registration & logged-in dashboard
2. **Volunteer** - Volunteer dashboard
3. **Doctor** - Doctor dashboard  
4. **Manager** - Manager dashboard
5. **IT Admin** - Admin dashboard (full CRUD access)

---

## ✅ Fixed Issues

1. ✅ Fixed image paths (backslashes → forward slashes)
2. ✅ Removed absolute Windows paths
3. ✅ Fixed duplicate script tags
4. ✅ All database connections verified

---

## 📖 For Detailed Information

See `PROJECT_ANALYSIS.md` for complete documentation.

---

**Project is ready to run! 🩸**

