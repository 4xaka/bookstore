# 🎓 ApexPlanet Full Stack Web Development Internship
## Complete 60-Day Project Portfolio

**Company:** ApexPlanet Software Pvt. Ltd.  
**Duration:** 60 Days  
**Technology Stack:** PHP, MySQL, HTML5, CSS3, JavaScript, Bootstrap 5  
**Contact:** +91 9905879870 | info@apexplanet.in

---

## 📚 Table of Contents
- [Overview](#overview)
- [All 5 Tasks Summary](#all-5-tasks-summary)
- [Complete Setup Guide](#complete-setup-guide)
- [Task-by-Task Implementation](#task-by-task-implementation)
- [Submission Guidelines](#submission-guidelines)
- [Project Structure](#project-structure)

---

## 🎯 Overview

This repository contains the complete implementation of all 5 tasks from the ApexPlanet Full Stack Web Development Internship Program. Each task builds upon the previous one, demonstrating progressive skill development from basic HTML/CSS to full-stack deployment.

### What You'll Build:
1. **Task 1:** Personal Portfolio Website with Git/GitHub
2. **Task 2:** Responsive Login/Registration UI with AJAX
3. **Task 3:** Full User Management System with Authentication & CRUD
4. **Task 4:** Real-World E-commerce/Booking Platform
5. **Task 5:** Deployed Capstone Project with Analytics

---

## 📋 All 5 Tasks Summary

### ✅ Task 1: Foundation & Environment Setup (Days 1-12)
**Objective:** Build solid foundation in web technologies and dev environment

**What You'll Learn:**
- XAMPP/WAMP/LAMP installation and configuration
- Git & GitHub fundamentals
- HTML5 semantic structure
- CSS3 styling (Flexbox, Grid, Animations)
- JavaScript basics (DOM, Events, Validation)
- PHP fundamentals
- MySQL database basics

**Deliverable:** Personal Portfolio Website hosted on GitHub Pages

**Files Included:**
```
task1_portfolio/
├── index.html
├── about.html
├── projects.html
├── contact.html
├── style.css
├── script.js
├── hello.php (PHP test)
└── README.md
```

---

### ✅ Task 2: Interactive UI & Frontend Development (Days 13-24)
**Objective:** Create responsive, interactive interfaces

**What You'll Learn:**
- Bootstrap 5 mastery (Grid, Components)
- Custom CSS styling
- Form validation with JavaScript
- AJAX basics for async requests
- Mobile-first responsive design
- Password strength indicators

**Deliverable:** Responsive Login & Registration UI with animations

**Files Included:**
```
task2_auth_ui/
├── login.html
├── register.html
├── auth.css
├── auth.js
├── checkUser.php (AJAX endpoint)
└── README.md
```

---

### ✅ Task 3: Backend Development & Database Integration (Days 25-36)
**Objective:** Implement dynamic features with PHP and MySQL

**What You'll Learn:**
- Database design & ER diagrams
- CRUD operations (Create, Read, Update, Delete)
- User authentication with password hashing
- Session management
- Role-based access control (User/Admin)
- File upload with validation
- SQL injection prevention
- XSS protection

**Deliverable:** User Management System with CRUD & Authentication

**Files Included:**
```
task3_user_management/
├── config.php (Security settings)
├── db.php (Database connection)
├── setup.sql (Database schema)
├── index.php (Homepage)
├── register.php (Registration)
├── login.php (Login)
├── logout.php (Logout)
├── dashboard.php (User dashboard)
├── edit_profile.php (Profile management)
├── admin_dashboard.php (Admin panel)
├── edit_user.php (Admin: edit users)
├── delete_user.php (Admin: delete users)
├── checkUser.php (AJAX email check)
├── auth.js (Frontend validation)
├── .htaccess (Security headers)
├── about.php
├── contact.php
├── projects.php
└── assets/uploads/ (Profile pictures)
```

**Security Features:**
- ✅ SQL Injection Protection (Prepared Statements)
- ✅ CSRF Protection (Tokens)
- ✅ XSS Prevention (Output Escaping)
- ✅ Secure File Uploads
- ✅ Password Hashing (bcrypt)
- ✅ Session Security

---

### ✅ Task 4: Real-World Full Stack Project (Days 37-48)
**Objective:** Build functional real-world application

**What You'll Learn:**
- Project planning & requirement analysis
- Database normalization
- Advanced CRUD with search & filters
- Pagination implementation
- Admin dashboard with statistics
- Data visualization basics

**Project Ideas:**
- Online Bookstore
- Food Ordering System
- Task Management System
- Inventory Management
- Hotel Booking System

**Deliverable:** Real-World Web Application with Admin Panel

**Files Included:**
```
task4_realworld_project/
├── config.php
├── db.php
├── setup.sql
├── index.php
├── login.php
├── register.php
├── dashboard.php
├── admin/
│   ├── dashboard.php
│   ├── manage_products.php
│   ├── manage_orders.php
│   └── analytics.php
├── products/
│   ├── list.php
│   ├── add.php
│   ├── edit.php
│   └── delete.php
├── orders/
│   ├── create.php
│   ├── view.php
│   └── history.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── functions.php
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
└── README.md
```

---

### ✅ Task 5: Capstone Project & Deployment (Days 49-60)
**Objective:** Deploy professional-grade project

**What You'll Learn:**
- Email OTP verification
- Advanced AJAX (real-time search/filtering)
- Chart.js for analytics
- Free hosting deployment (000webhost/InfinityFree)
- GitHub repo linking
- Project documentation

**Project Ideas:**
- E-learning Portal
- Job Board Platform
- Blogging CMS
- Social Network
- Event Management System

**Deliverable:** Live-deployed Capstone Project

**Files Included:**
```
task5_capstone/
├── Full application code
├── PROJECT_REPORT.pdf
├── DEPLOYMENT_GUIDE.md
├── ER_DIAGRAM.png
├── WIREFRAMES.pdf
└── README.md
```

---

## 🚀 Complete Setup Guide

### Prerequisites
- **XAMPP** (recommended) or WAMP/LAMP
- **Git** installed
- **GitHub** account
- **VS Code** or any code editor
- Modern web browser (Chrome/Firefox)

### Step-by-Step Installation

#### 1. Install XAMPP
```bash
# Download from: https://www.apachefriends.org/
# Install to default location (C:\xampp on Windows)
# Start Apache and MySQL from XAMPP Control Panel
```

#### 2. Setup Git & GitHub
```bash
# Install Git: https://git-scm.com/downloads

# Configure Git
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"

# Create GitHub account: https://github.com/signup
```

#### 3. Clone/Download This Repository
```bash
# Option A: Clone with Git
git clone https://github.com/your-username/apex-internship.git
cd apex-internship

# Option B: Download ZIP
# Extract to C:\xampp\htdocs\apex-internship
```

#### 4. Database Setup (For Tasks 3, 4, 5)
```bash
# 1. Open browser: http://localhost/phpmyadmin
# 2. Click "New" to create database
# 3. Name it: internship_db
# 4. Click "Import" tab
# 5. Choose setup.sql file
# 6. Click "Go"
```

#### 5. Configure Database Connection
Edit `db.php` in each task folder:
```php
$servername = "localhost";
$username = "root";        // Change if different
$password = "";            // Change if you set password
$dbname = "internship_db";
```

#### 6. Create Upload Directory (Task 3+)
```bash
# For Windows
mkdir C:\xampp\htdocs\apex-internship\task3_user_management\assets\uploads

# For Mac/Linux
mkdir -p /opt/lampp/htdocs/apex-internship/task3_user_management/assets/uploads
chmod 755 /opt/lampp/htdocs/apex-internship/task3_user_management/assets/uploads
```

#### 7. Access the Application
```
Task 1: http://localhost/apex-internship/task1_portfolio/
Task 2: http://localhost/apex-internship/task2_auth_ui/
Task 3: http://localhost/apex-internship/task3_user_management/
Task 4: http://localhost/apex-internship/task4_realworld_project/
Task 5: http://localhost/apex-internship/task5_capstone/
```

---

## 📝 Task-by-Task Implementation Guide

### TASK 1: Portfolio Website

**1. Create Project Structure**
```bash
cd C:\xampp\htdocs
mkdir task1_portfolio
cd task1_portfolio
```

**2. Initialize Git**
```bash
git init
git add .
git commit -m "Initial commit: Portfolio structure"
```

**3. Create GitHub Repository**
- Go to GitHub.com
- Click "New Repository"
- Name: task1-portfolio
- Create repository

**4. Push to GitHub**
```bash
git remote add origin https://github.com/YOUR_USERNAME/task1-portfolio.git
git branch -M main
git push -u origin main
```

**5. Enable GitHub Pages**
- Go to repository Settings
- Click "Pages"
- Source: main branch
- Save

**6. Your Portfolio is Live!**
```
https://YOUR_USERNAME.github.io/task1-portfolio/
```

**Minimum Requirements:**
- ✅ At least 4 pages (Home, About, Projects, Contact)
- ✅ Responsive design
- ✅ Contact form
- ✅ Embedded video (YouTube iframe)
- ✅ At least 10 Git commits
- ✅ 5-minute demo video

---

### TASK 2: Login/Registration UI

**Key Features to Implement:**

**1. Bootstrap Grid System**
```html
<div class="container">
  <div class="row">
    <div class="col-md-6">Left Column</div>
    <div class="col-md-6">Right Column</div>
  </div>
</div>
```

**2. Form Validation**
```javascript
// Email validation
function validateEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

// Password match check
if(password !== confirmPassword) {
  alert("Passwords don't match!");
  return false;
}
```

**3. AJAX Email Check**
```javascript
fetch('checkUser.php?email=' + email)
  .then(response => response.json())
  .then(data => {
    if(data.status === 'exists') {
      showMessage('Email already registered', 'error');
    }
  });
```

**4. Show/Hide Password**
```javascript
document.getElementById('togglePass').addEventListener('click', function() {
  let passwordField = document.getElementById('password');
  passwordField.type = passwordField.type === 'password' ? 'text' : 'password';
});
```

**Minimum Requirements:**
- ✅ Responsive Bootstrap 5 UI
- ✅ Smooth animations (CSS transitions)
- ✅ Client-side form validation
- ✅ AJAX email check (dummy data)
- ✅ Password strength indicator
- ✅ Show/hide password toggle
- ✅ 3-5 minute demo video

---

### TASK 3: User Management System

**Database Schema:**
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    profile_pic VARCHAR(255) DEFAULT 'assets/uploads/default-avatar.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Key Security Features:**

**1. Password Hashing**
```php
// Registration
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Login
if(password_verify($inputPassword, $hashedPassword)) {
  // Login successful
}
```

**2. CSRF Protection**
```php
// Generate token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Validate token
if(!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
  die("Invalid CSRF token");
}
```

**3. SQL Injection Prevention**
```php
$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
```

**4. XSS Prevention**
```php
function escape($string) {
  return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

echo escape($userInput);
```

**5. File Upload Security**
```php
$allowed = ['image/jpeg', 'image/png', 'image/jpg'];
$maxSize = 5 * 1024 * 1024; // 5MB

if(!in_array($_FILES['file']['type'], $allowed)) {
  die("Invalid file type");
}

if($_FILES['file']['size'] > $maxSize) {
  die("File too large");
}

$newName = uniqid('profile_', true) . '.' . $extension;
move_uploaded_file($tmpName, 'assets/uploads/' . $newName);
```

**Admin vs User Access:**
```php
// Check if admin
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}
```

**Minimum Requirements:**
- ✅ User registration with validation
- ✅ Secure login/logout
- ✅ Profile picture upload
- ✅ CRUD operations (Create, Read, Update, Delete)
- ✅ Admin panel for user management
- ✅ Role-based access control
- ✅ All security measures implemented
- ✅ 8-minute demo video

---

### TASK 4: Real-World Project

**Example: Online Bookstore**

**Database Schema:**
```sql
-- Users table (from Task 3)

-- Books table
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);
```

**Key Features:**

**1. Search & Filter**
```php
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "SELECT * FROM books WHERE 1=1";
if($search) {
  $sql .= " AND (title LIKE ? OR author LIKE ?)";
}
if($category) {
  $sql .= " AND category=?";
}
```

**2. Pagination**
```php
$perPage = 10;
$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * $perPage;

$sql = "SELECT * FROM books LIMIT $perPage OFFSET $offset";
```

**3. Admin Analytics**
```php
// Total sales
$sql = "SELECT SUM(total_amount) as total FROM orders WHERE status='completed'";

// Orders per day
$sql = "SELECT DATE(created_at) as date, COUNT(*) as count 
        FROM orders 
        GROUP BY DATE(created_at)";
```

**Minimum Requirements:**
- ✅ Full authentication system
- ✅ Product/Item management (CRUD)
- ✅ Order/Booking system
- ✅ Search and filters
- ✅ Pagination
- ✅ Admin dashboard with statistics
- ✅ Responsive design
- ✅ 10-minute demo video

---

### TASK 5: Capstone Project

**Example: E-Learning Platform**

**Additional Features:**

**1. Email OTP Verification**
```php
// Generate OTP
$otp = rand(100000, 999999);
$_SESSION['otp'] = $otp;
$_SESSION['otp_time'] = time();

// Send email (using PHPMailer)
$mail->Body = "Your OTP is: $otp";
$mail->send();

// Verify OTP
if($_POST['otp'] == $_SESSION['otp']) {
  if(time() - $_SESSION['otp_time'] < 300) { // 5 minutes
    // OTP valid
  }
}
```

**2. Real-time Search (AJAX)**
```javascript
document.getElementById('searchInput').addEventListener('keyup', function() {
  let query = this.value;
  
  fetch('search.php?q=' + query)
    .then(response => response.json())
    .then(data => {
      displayResults(data);
    });
});
```

**3. Analytics Dashboard (Chart.js)**
```html
<canvas id="myChart"></canvas>

<script>
const ctx = document.getElementById('myChart');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
    datasets: [{
      label: 'Monthly Revenue',
      data: [12, 19, 3, 5, 2],
      backgroundColor: 'rgba(75, 192, 192, 0.2)',
      borderColor: 'rgba(75, 192, 192, 1)',
      borderWidth: 1
    }]
  }
});
</script>
```

**4. Deployment Steps**

**Option A: 000webhost**
```
1. Go to: https://www.000webhost.com/
2. Sign up for free account
3. Create new website
4. Upload files via File Manager or FTP
5. Create database in MySQL Databases
6. Import your setup.sql
7. Update db.php with new credentials
```

**Option B: InfinityFree**
```
1. Go to: https://infinityfree.net/
2. Sign up for free account
3. Create new account
4. Note your MySQL credentials
5. Upload via FTP (FileZilla)
6. Import database via phpMyAdmin
7. Update configuration
```

**Minimum Requirements:**
- ✅ Unique, innovative project idea
- ✅ Email OTP verification
- ✅ Real-time AJAX features
- ✅ Analytics dashboard
- ✅ Deployed on free hosting
- ✅ Professional project report (PDF)
- ✅ Complete documentation
- ✅ 12-minute presentation video

---

## 📤 Submission Guidelines

### For Each Task:

**1. Prepare Your Code**
- Complete all features
- Test thoroughly
- Add comments to code
- Create README.md

**2. Create Screen Recording**
- Use OBS Studio, Loom, or similar
- Show all features
- Explain your code
- Demonstrate functionality
- Duration as per task requirements

**3. Upload to LinkedIn**
- Go to your profile
- Click "Add profile section"
- Select "Featured"
- Upload video
- Add description
- Copy video link

**4. Create GitHub Repository**
```bash
# Initialize Git
git init
git add .
git commit -m "Task X: [Task Name]"

# Create repo on GitHub
# Link and push
git remote add origin https://github.com/YOUR_USERNAME/task-X.git
git branch -M main
git push -u origin main
```

**5. Submit on ApexPlanet Platform**
- Go to: ApexPlanet Internship Portal
- Register/Login
- Navigate to "Manage Task"
- Verify with offer letter ID and email
- Fill in task details:
  - LinkedIn video link
  - GitHub repository link
  - Any additional notes
- Submit

**6. Move to Next Task**
- After submission, unlock next task
- Repeat process

---

## 📁 Complete Project Structure

```
apex-internship-complete/
│
├── README.md (This file)
├── SECURITY_GUIDE.md
├── DEPLOYMENT_GUIDE.md
├── GIT_WORKFLOW.md
│
├── task1_portfolio/
│   ├── index.html
│   ├── about.html
│   ├── projects.html
│   ├── contact.html
│   ├── style.css
│   ├── script.js
│   ├── hello.php
│   └── README.md
│
├── task2_auth_ui/
│   ├── login.html
│   ├── register.html
│   ├── auth.css
│   ├── auth.js
│   ├── checkUser.php
│   └── README.md
│
├── task3_user_management/
│   ├── config.php
│   ├── db.php
│   ├── setup.sql
│   ├── index.php
│   ├── register.php
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── edit_profile.php
│   ├── admin_dashboard.php
│   ├── edit_user.php
│   ├── delete_user.php
│   ├── checkUser.php
│   ├── about.php
│   ├── contact.php
│   ├── projects.php
│   ├── auth.js
│   ├── .htaccess
│   ├── assets/
│   │   └── uploads/
│   └── README.md
│
├── task4_realworld_project/
│   ├── [Full application structure]
│   ├── admin/
│   ├── products/
│   ├── orders/
│   ├── includes/
│   ├── assets/
│   └── README.md
│
└── task5_capstone/
    ├── [Complete capstone structure]
    ├── PROJECT_REPORT.pdf
    ├── DEPLOYMENT_GUIDE.md
    ├── ER_DIAGRAM.png
    └── README.md
```

---

## 🔧 Troubleshooting

### Common Issues & Solutions

**1. "Cannot connect to database"**
```
Solution:
- Check XAMPP MySQL is running
- Verify database credentials in db.php
- Ensure database exists in phpMyAdmin
- Check database name matches
```

**2. "File upload not working"**
```
Solution:
- Check assets/uploads/ exists
- Verify folder permissions (755)
- Check PHP upload limits in php.ini
- Ensure form has enctype="multipart/form-data"
```

**3. "Session not working"**
```
Solution:
- Ensure session_start() is at top of file
- Check no output before session_start()
- Verify session directory is writable
- Clear browser cookies
```

**4. "AJAX not working"**
```
Solution:
- Check browser console for errors
- Verify endpoint URL is correct
- Ensure PHP file returns proper response
- Check CORS if needed
```

**5. "GitHub Pages not showing CSS"**
```
Solution:
- Use relative paths: ./style.css not /style.css
- Check file names (case-sensitive)
- Wait 5-10 minutes for deployment
- Clear browser cache
```

---

## 🎓 Learning Resources

### Official Documentation
- **PHP:** https://www.php.net/docs.php
- **MySQL:** https://dev.mysql.com/doc/
- **Bootstrap:** https://getbootstrap.com/docs/5.3/
- **Git:** https://git-scm.com/doc

### Video Tutorials
- **freeCodeCamp:** YouTube channel
- **Traversy Media:** YouTube channel
- **The Net Ninja:** YouTube channel
- **Programming with Mosh:** YouTube channel

### Practice Platforms
- **W3Schools:** https://www.w3schools.com/
- **MDN Web Docs:** https://developer.mozilla.org/
- **PHP The Right Way:** https://phptherightway.com/

---

## 📞 Support & Contact

**ApexPlanet Software Pvt. Ltd.**
- **Phone:** +91 9905879870
- **Email:** info@apexplanet.in
- **Website:** [ApexPlanet Internship Portal]

**For Technical Issues:**
1. Check troubleshooting section above
2. Review task-specific README
3. Check error logs (PHP error_log)
4. Contact ApexPlanet support

---

## ✅ Final Checklist

Before submitting each task:

**Code Quality:**
- [ ] All features working
- [ ] No console errors
- [ ] Code properly commented
- [ ] Files organized
- [ ] README.md included

**Security (Tasks 3-5):**
- [ ] Prepared statements used
- [ ] CSRF tokens implemented
- [ ] XSS prevention applied
- [ ] File uploads validated
- [ ] Passwords hashed

**Documentation:**
- [ ] README.md complete
- [ ] Setup instructions clear
- [ ] Database schema documented
- [ ] Features listed

**Git & GitHub:**
- [ ] At least 10 commits
- [ ] Descriptive commit messages
- [ ] Repository is public
- [ ] README.md in repo

**Demo Video:**
- [ ] Correct duration
- [ ] All features shown
- [ ] Clear audio
- [ ] Uploaded to LinkedIn
- [ ] Link copied

**Submission:**
- [ ] Verified on ApexPlanet portal
- [ ] LinkedIn link correct
- [ ] GitHub link correct
- [ ] Task submitted

---

## 🏆 Success Tips

1. **Start Early:** Don't wait until deadline
2. **Test Thoroughly:** Check all features work
3. **Document Well:** Good README helps evaluation
4. **Commit Often:** Small, frequent commits are better
5. **Ask Questions:** Contact support if stuck
6. **Be Creative:** Add your own unique features
7. **Stay Organized:** Keep files and folders neat
8. **Backup Regularly:** Use Git to save progress
9. **Learn, Don't Copy:** Understand what you're doing
10. **Have Fun:** Enjoy the learning process!

---

## 📜 License & Credits

**Project:** ApexPlanet Internship Portfolio  
**Created by:** [Your Name]  
**Internship Program:** ApexPlanet Software Pvt. Ltd.  
**Year:** 2026

---

## 🎉 Conclusion

This internship will take you from HTML basics to deploying full-stack web applications. Each task builds on the previous one, so take your time to understand concepts before moving forward.

**Remember:**
- Quality over speed
- Understanding over memorization
- Practice makes perfect
- Don't be afraid to experiment
- Every error is a learning opportunity

**Good luck with your internship! 🚀**

---

**Last Updated:** February 2026  
**Version:** 1.0  
**Status:** Complete & Ready for Submission
