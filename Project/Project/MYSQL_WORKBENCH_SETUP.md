# MySQL Workbench Setup Guide - Blood Share Project

## 📋 MySQL Version Recommendation

### **Recommended Version:**
- **MySQL 8.0** (Latest stable version) ✅ **RECOMMENDED**
- **MySQL 5.7** (Older stable version) ✅ **Also works**

### **Why MySQL 8.0?**
- Latest features and security updates
- Better performance
- Full compatibility with this project
- Better support for modern PHP versions
- Active development and support

### **Why MySQL 5.7?**
- More stable (if you prefer older versions)
- Still fully supported
- Works perfectly with this project

---

## 🔗 Download Links

### **Option 1: MySQL Community Server (Recommended)**

**MySQL 8.0 Download:**
- **Official Download Page:** https://dev.mysql.com/downloads/mysql/
- **Direct Windows Installer (MSI):** https://dev.mysql.com/downloads/installer/
- **Choose:** "mysql-installer-community" (free version)

**MySQL 5.7 Download:**
- **MySQL 5.7 Archive:** https://dev.mysql.com/downloads/mysql/5.7.html
- **Windows Installer:** https://dev.mysql.com/downloads/installer/ (select 5.7 version)

### **Option 2: MySQL via XAMPP (Includes MySQL + Apache + PHP)**

If you want everything in one package:
- **XAMPP Download:** https://www.apachefriends.org/download.html
- Includes: Apache, MySQL, PHP, phpMyAdmin
- MySQL version: Usually 8.0 or latest stable

### **Option 3: MySQL Workbench (You Already Have This!)**

MySQL Workbench is just a **database management tool** - it doesn't include the MySQL server itself.

**If you need to download MySQL Workbench:**
- **Download:** https://dev.mysql.com/downloads/workbench/
- **Version:** Latest (8.0.x)

---

## 🚀 Setup Instructions Using MySQL Workbench

### **Step 1: Install MySQL Server**

1. **Download MySQL Community Server** from the links above
2. **Run the installer** (mysql-installer-community)
3. **Choose Setup Type:** 
   - Select **"Developer Default"** (includes MySQL Server + Workbench + other tools)
   - OR **"Server only"** if you already have Workbench
4. **During Installation:**
   - Set **root password** (remember this password!)
   - Or leave password empty (not recommended for security)
   - Note down your MySQL port (default: **3306**)
   - Complete the installation

### **Step 2: Start MySQL Service**

1. **Open Services** (Windows):
   - Press `Win + R`
   - Type: `services.msc`
   - Press Enter
   - Find **"MySQL80"** or **"MySQL"**
   - Right-click → **Start** (if not running)

2. **OR Use MySQL Workbench:**
   - Open MySQL Workbench
   - It should automatically connect if MySQL is running

### **Step 3: Create Database Using MySQL Workbench**

1. **Open MySQL Workbench**

2. **Connect to MySQL Server:**
   - Click on your local connection (usually named "Local instance MySQL80" or similar)
   - Enter your root password (if you set one)
   - Click **"OK"**

3. **Create the Database:**
   - In the SQL Editor, type:
   ```sql
   CREATE DATABASE blood_share;
   ```
   - Click the **Execute** button (⚡ lightning bolt icon)
   - Or press `Ctrl + Enter`

4. **Set Default Collation:**
   ```sql
   ALTER DATABASE blood_share CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```
   - Execute this command

5. **Select the Database:**
   - In the left sidebar, right-click on **"blood_share"**
   - Click **"Set as Default Schema"**

### **Step 4: Create Tables**

You have two options:

#### **Option A: Import SQL File (If you have one)**
1. In MySQL Workbench, go to **Server** → **Data Import**
2. Select **"Import from Self-Contained File"**
3. Browse and select your `.sql` file
4. Under **"Default Target Schema"**, select `blood_share`
5. Click **"Start Import"**

#### **Option B: Create Tables Manually**

Based on the project code, you'll need to create these main tables. Here's a basic structure to get started:

```sql
-- Use the database
USE blood_share;

-- Donor Registration Form Table
CREATE TABLE Donor_reg_form (
    Reg_ID INT AUTO_INCREMENT PRIMARY KEY,
    First_Name VARCHAR(50) NOT NULL,
    Last_Name VARCHAR(50) NOT NULL,
    Address TEXT,
    NIC VARCHAR(20) UNIQUE NOT NULL,
    Passcode VARCHAR(255) NOT NULL,
    Phone_1 VARCHAR(20),
    Phone_2 VARCHAR(20),
    Email_1 VARCHAR(100),
    Email_2 VARCHAR(100),
    DOB DATE,
    Height INT,
    Weight INT,
    Gender VARCHAR(10),
    Blood_Type VARCHAR(5),
    A1 VARCHAR(10),
    A2 VARCHAR(10),
    A3 VARCHAR(10),
    A4 DATE,
    A5 VARCHAR(10),
    A6 VARCHAR(10),
    A7 VARCHAR(10),
    A8 VARCHAR(10),
    A9 VARCHAR(10),
    A10 VARCHAR(10),
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Donor Table (Approved Donors)
CREATE TABLE Donor (
    Donor_ID INT AUTO_INCREMENT PRIMARY KEY,
    First_Name VARCHAR(50) NOT NULL,
    Last_Name VARCHAR(50) NOT NULL,
    NIC VARCHAR(20) UNIQUE NOT NULL,
    Passcode VARCHAR(255) NOT NULL,
    Address TEXT,
    DOB DATE,
    Height INT,
    Weight INT,
    Gender VARCHAR(10),
    Blood_Type VARCHAR(5),
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Volunteer Table
CREATE TABLE Volunteer (
    Vol_ID INT AUTO_INCREMENT PRIMARY KEY,
    First_Name VARCHAR(50) NOT NULL,
    Last_Name VARCHAR(50) NOT NULL,
    NIC VARCHAR(20) UNIQUE NOT NULL,
    Passcode VARCHAR(255) NOT NULL,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Doctor Table
CREATE TABLE Doctor (
    Doctor_ID INT AUTO_INCREMENT PRIMARY KEY,
    First_Name VARCHAR(50) NOT NULL,
    Last_Name VARCHAR(50) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Passcode VARCHAR(255) NOT NULL,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Manager Table
CREATE TABLE Manager (
    Manager_ID INT AUTO_INCREMENT PRIMARY KEY,
    First_Name VARCHAR(50) NOT NULL,
    Last_Name VARCHAR(50) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Passcode VARCHAR(255) NOT NULL,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blood Donation Program Table
CREATE TABLE blood_donation_program (
    Program_ID INT AUTO_INCREMENT PRIMARY KEY,
    Program_name VARCHAR(100) NOT NULL,
    Description TEXT,
    Location VARCHAR(200),
    Start_time TIME,
    End_time TIME,
    P_date DATE,
    Created_At TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Donor Phone Numbers
CREATE TABLE Donor_phone (
    Phone_ID INT AUTO_INCREMENT PRIMARY KEY,
    Donor_ID INT,
    Phone_Number VARCHAR(20),
    FOREIGN KEY (Donor_ID) REFERENCES Donor(Donor_ID) ON DELETE CASCADE
);

-- Donor Email Addresses
CREATE TABLE Donor_email (
    Email_ID INT AUTO_INCREMENT PRIMARY KEY,
    Donor_ID INT,
    Email_Address VARCHAR(100),
    FOREIGN KEY (Donor_ID) REFERENCES Donor(Donor_ID) ON DELETE CASCADE
);

-- Volunteer Phone Numbers
CREATE TABLE vol_phone (
    Phone_ID INT AUTO_INCREMENT PRIMARY KEY,
    Vol_ID INT,
    Phone_Number VARCHAR(20),
    FOREIGN KEY (Vol_ID) REFERENCES Volunteer(Vol_ID) ON DELETE CASCADE
);

-- Volunteer Email Addresses
CREATE TABLE vol_email (
    Email_ID INT AUTO_INCREMENT PRIMARY KEY,
    Vol_ID INT,
    Email_Address VARCHAR(100),
    FOREIGN KEY (Vol_ID) REFERENCES Volunteer(Vol_ID) ON DELETE CASCADE
);
```

**Execute each CREATE TABLE statement one by one.**

### **Step 5: Update Database Connection in Project**

Since you're using standalone MySQL (not XAMPP's MySQL), you need to update the connection files:

**Update all `Dbconnection.php` files** in:
- `Donor/Dbconnection.php`
- `Donorlog/Dbconnection.php`
- `Volunteer/Dbconnection.php`
- `Doctor/Dbconnection.php`
- `Manager/Dbconnection.php`
- `IT Admin/Dbconnection.php`

**Change from:**
```php
<?php
$hostname = "localhost";
$username = "root";
$password = "";  // Empty password
$dbname = "blood_share";
$connect = mysqli_connect($hostname, $username, $password, $dbname) or die("Failed to connect");
?>
```

**To (if you set a password):**
```php
<?php
$hostname = "localhost";
$username = "root";
$password = "YOUR_MYSQL_PASSWORD";  // Your MySQL root password
$dbname = "blood_share";
$connect = mysqli_connect($hostname, $username, $password, $dbname) or die("Failed to connect");
?>
```

**Or keep it empty if you didn't set a password:**
```php
<?php
$hostname = "localhost";
$username = "root";
$password = "";  // No password
$dbname = "blood_share";
$connect = mysqli_connect($hostname, $username, $password, $dbname) or die("Failed to connect");
?>
```

---

## 🔧 Verify MySQL Installation

### **Check MySQL Version:**
1. Open MySQL Workbench
2. Connect to your server
3. Run this query:
   ```sql
   SELECT VERSION();
   ```
4. You should see something like: `8.0.xx` or `5.7.xx`

### **Check if MySQL is Running:**
1. Open **Command Prompt** (as Administrator)
2. Type: `mysql --version`
3. You should see the MySQL version

### **Test Connection:**
1. In MySQL Workbench, try to connect
2. If connection succeeds, MySQL is running correctly

---

## 📝 Important Notes

### **MySQL Port:**
- Default port: **3306**
- If you changed it, update the connection in `Dbconnection.php`:
  ```php
  $hostname = "localhost:3307";  // If you changed port
  ```

### **MySQL Service:**
- MySQL runs as a Windows service
- It should start automatically when Windows starts
- You can control it from Services (`services.msc`)

### **Security:**
- **Set a root password** for production use
- For development, empty password is OK (but not recommended)

### **PHP MySQLi Extension:**
- Make sure PHP has MySQLi extension enabled
- Check `php.ini` file for: `extension=mysqli`
- If using XAMPP, it's usually enabled by default

---

## 🎯 Quick Checklist

- [ ] MySQL Server installed (8.0 or 5.7)
- [ ] MySQL Service is running
- [ ] MySQL Workbench can connect
- [ ] Database `blood_share` created
- [ ] Tables created (or SQL file imported)
- [ ] `Dbconnection.php` files updated with correct password
- [ ] PHP MySQLi extension enabled
- [ ] Test connection from PHP code

---

## 🆘 Troubleshooting

### **Issue: "Failed to connect" error**
- **Solution:** 
  - Check MySQL service is running
  - Verify username/password in `Dbconnection.php`
  - Check MySQL port (default: 3306)

### **Issue: MySQL Workbench can't connect**
- **Solution:**
  - Check MySQL service is running
  - Verify root password
  - Check firewall settings

### **Issue: PHP can't connect to MySQL**
- **Solution:**
  - Check MySQLi extension is enabled in `php.ini`
  - Verify database credentials
  - Check MySQL service is running

### **Issue: "Access denied" error**
- **Solution:**
  - Check username/password
  - Verify root user has proper permissions
  - Reset MySQL root password if needed

---

## 📚 Additional Resources

- **MySQL Official Documentation:** https://dev.mysql.com/doc/
- **MySQL Workbench Documentation:** https://dev.mysql.com/doc/workbench/en/
- **MySQL Community Forums:** https://forums.mysql.com/

---

**Good luck with your database setup! 🗄️**

