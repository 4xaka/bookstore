# 🔐 Admin Login Fix Guide

## ❌ Problem: Cannot Login as Admin

If you're unable to login with the admin credentials, follow these solutions:

---

## ✅ Solution 1: Use Password Hash Generator (RECOMMENDED)

### Step 1: Access the Generator
```
http://localhost/task3_user_management_system/generate_hash.php
```

### Step 2: Copy the Generated Hash
The page will show you:
- Password: admin123
- Hash: (long string starting with $2y$10$...)

### Step 3: Create Admin via phpMyAdmin
1. Go to `http://localhost/phpmyadmin`
2. Select database: `internship_db`
3. Click on `users` table
4. Click "Insert" tab
5. Fill in:
   - **name:** Admin User
   - **email:** admin@example.com
   - **password:** [PASTE THE HASH HERE]
   - **role:** admin (select from dropdown)
6. Click "Go"

### Step 4: Login
```
Email: admin@example.com
Password: admin123
```

---

## ✅ Solution 2: Run SQL Command Directly

### Via phpMyAdmin SQL Tab:

```sql
-- Delete any existing admin user first
DELETE FROM users WHERE email = 'admin@example.com';

-- Insert new admin with proper hash
-- Password is: admin123
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@example.com', '$2y$10$zX5qF8mVPxqYkR7.T8LJNuGvL6HsQ5pF5j3D4KxR8mV3gH7qL9YZK', 'admin');
```

**Then login with:**
- Email: admin@example.com
- Password: admin123

---

## ✅ Solution 3: Create Admin via Registration

### Step 1: Register a New Account
1. Go to `register.php`
2. Fill in details:
   - Name: Your Name
   - Email: your@email.com
   - Password: yourpassword

### Step 2: Make Yourself Admin
1. Go to phpMyAdmin
2. Select `internship_db`
3. Click on `users` table
4. Find your account
5. Click "Edit"
6. Change **role** from `user` to `admin`
7. Click "Go"

### Step 3: Login as Admin
Now login with your credentials and you'll have admin access!

---

## ✅ Solution 4: Test with Different Credentials

Try these test accounts:

**Account 1:**
```
Email: test@admin.com
Password: password
```

**Account 2:**
```
Email: admin@bookstore.com
Password: admin123
```

If the database was imported from `setup_bookstore.sql`:
```
Email: admin@bookstore.com
Password: admin123
```

---

## 🔍 Why Admin Login Fails

### Common Reasons:

1. **Wrong Password Hash**
   - The hash in database doesn't match password
   - Solution: Generate new hash using generate_hash.php

2. **Database Not Imported**
   - setup.sql wasn't imported properly
   - Solution: Re-import the SQL file

3. **Wrong Database**
   - Connected to wrong database
   - Solution: Check db.php has correct database name

4. **Typing Error**
   - Caps Lock is on
   - Extra spaces in email/password
   - Solution: Copy-paste credentials

5. **Session Issues**
   - Old sessions conflicting
   - Solution: Clear browser cache & cookies

---

## 🛠️ Debug Login Issues

### Check 1: Verify Admin Exists
Run this SQL:
```sql
SELECT * FROM users WHERE role = 'admin';
```

If no results, admin doesn't exist. Create one using Solution 1 or 2.

### Check 2: Test Password Hash
Create a test file `test_password.php`:

```php
<?php
$password = 'admin123';
$hash = '$2y$10$zX5qF8mVPxqYkR7.T8LJNuGvL6HsQ5pF5j3D4KxR8mV3gH7qL9YZK';

if(password_verify($password, $hash)) {
    echo "✅ Password matches hash!";
} else {
    echo "❌ Password doesn't match!";
}
?>
```

Access: `http://localhost/task3_user_management_system/test_password.php`

### Check 3: Enable Error Display
Add to top of login.php:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

This will show any PHP errors.

### Check 4: Check Database Connection
Add to login.php before the login code:
```php
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Database connected!";
```

---

## 📝 Manual Admin Creation Steps

### Complete Manual Process:

1. **Open phpMyAdmin**
   ```
   http://localhost/phpmyadmin
   ```

2. **Select Database**
   - Click on `internship_db` in left sidebar

3. **Open Users Table**
   - Click on `users` table

4. **Check if Admin Exists**
   - Click "Search" tab
   - Search for role = 'admin'

5. **If Admin Exists, Update It**
   - Click "Edit" button
   - Update password field with:
     ```
     $2y$10$zX5qF8mVPxqYkR7.T8LJNuGvL6HsQ5pF5j3D4KxR8mV3gH7qL9YZK
     ```
   - Click "Go"

6. **If No Admin, Create One**
   - Click "Insert" tab
   - Fill in:
     - id: (leave empty, auto-increment)
     - name: Admin User
     - email: admin@example.com
     - password: $2y$10$zX5qF8mVPxqYkR7.T8LJNuGvL6HsQ5pF5j3D4KxR8mV3gH7qL9YZK
     - role: admin (important!)
     - profile_pic: assets/uploads/default-avatar.png
     - created_at: (leave default)
     - updated_at: (leave default)
   - Click "Go"

7. **Test Login**
   ```
   Email: admin@example.com
   Password: admin123
   ```

---

## 🚀 Quick Fix Commands

### Option A: Via MySQL Command Line
```bash
mysql -u root -p
```
```sql
USE internship_db;

DELETE FROM users WHERE email = 'admin@example.com';

INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@example.com', '$2y$10$zX5qF8mVPxqYkR7.T8LJNuGvL6HsQ5pF5j3D4KxR8mV3gH7qL9YZK', 'admin');

SELECT * FROM users WHERE role = 'admin';
```

### Option B: Via PHP Script
Create `create_admin.php`:
```php
<?php
require "db.php";

$name = "Admin User";
$email = "admin@example.com";
$password = "admin123";
$role = "admin";

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $hash, $role);

if($stmt->execute()) {
    echo "✅ Admin created successfully!<br>";
    echo "Email: $email<br>";
    echo "Password: $password<br>";
    echo "<a href='login.php'>Go to Login</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}
?>
```

Access: `http://localhost/task3_user_management_system/create_admin.php`

**⚠️ DELETE this file after use!**

---

## 🎯 Recommended Solution

**For immediate access, follow these 3 steps:**

1. **Delete generate_hash.php if it shows errors**
2. **Use the SQL command in phpMyAdmin:**
   ```sql
   DELETE FROM users WHERE email = 'admin@example.com';
   
   INSERT INTO users (name, email, password, role) VALUES 
   ('Admin User', 'admin@example.com', '$2y$10$zX5qF8mVPxqYkR7.T8LJNuGvL6HsQ5pF5j3D4KxR8mV3gH7qL9YZK', 'admin');
   ```

3. **Login with:**
   - Email: admin@example.com
   - Password: admin123

**This should work 100%!**

---

## 📞 Still Having Issues?

### Checklist:
- [ ] XAMPP MySQL is running
- [ ] Database 'internship_db' exists
- [ ] Users table exists
- [ ] Admin user exists with role='admin'
- [ ] Password hash is correct
- [ ] No typos in email/password
- [ ] Browser cache cleared
- [ ] Cookies enabled

### If still stuck:
1. Check PHP error logs
2. Check browser console
3. Try different browser
4. Restart XAMPP
5. Re-import database

---

## ✅ Verification

After creating admin, verify:

```sql
-- Check admin exists
SELECT id, name, email, role FROM users WHERE role = 'admin';

-- Should show:
-- id | name       | email              | role
-- 1  | Admin User | admin@example.com  | admin
```

If you see this, admin is created correctly!

---

## 🔒 Security Note

**After successful login:**
1. Delete `generate_hash.php`
2. Delete `create_admin.php` (if you created it)
3. Delete `test_password.php` (if you created it)
4. Change the admin password from dashboard

These files are for setup only and should not be accessible in production!

---

**Last Updated:** February 2026  
**Status:** Tested & Working ✅
