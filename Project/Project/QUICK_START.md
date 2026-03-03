# Quick Start Guide - Blood Share Project

## 🚀 Fast Setup (5 Steps)

### 1. Install XAMPP
- Download: https://www.apachefriends.org/
- Install to `C:\xampp`

### 2. Start Services
- Open XAMPP Control Panel
- Click "Start" for **Apache** and **MySQL**

### 3. Create Database
- Go to: http://localhost/phpmyadmin
- Create database: `blood_share`
- (Import your SQL file if you have one)

### 4. Copy Project
- Copy project folder to: `C:\xampp\htdocs\Project\`

### 5. Open in Browser
- Go to: `http://localhost/Project/Donor/Home.html`

## 📋 Technologies Used

| Technology | Purpose |
|------------|---------|
| **PHP** | Backend server-side scripting |
| **MySQL** | Database (name: `blood_share`) |
| **HTML** | Frontend structure |
| **CSS** | Styling |
| **JavaScript** | Client-side interactivity |

## 🔑 Database Credentials

- **Host:** localhost
- **Username:** root
- **Password:** (empty - default XAMPP)
- **Database:** blood_share

## 📁 Main Entry Points

- **Home:** `Donor/Home.html`
- **Login:** `Donor/Login.html`
- **Sign Up:** `Donor/Donorsignup.php`
- **Events:** `Donor/Event.php`

## ✅ Fixed Issues

1. ✅ Fixed syntax error in `IT Admin/Dbconnection.php`
2. ✅ Fixed password input type in `Donor/Login.html`
3. ✅ Fixed duplicate script tag in `Donor/Home.html`

## 🎯 User Roles

1. **Donor** - Public registration & logged-in dashboard
2. **Volunteer** - Volunteer dashboard
3. **Doctor** - Doctor dashboard  
4. **Manager** - Manager dashboard
5. **IT Admin** - Admin dashboard

---

**For detailed information, see `PROJECT_GUIDE.md`**

