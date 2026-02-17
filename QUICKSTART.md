# Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Step 1: Database Setup
1. Open phpMyAdmin
2. Create a new database named `internship_db`
3. Import the `setup.sql` file
4. Done! Database is ready.

### Step 2: File Setup
1. Upload all files to your web server (e.g., `htdocs` or `public_html`)
2. Create folder: `assets/uploads/`
3. Set permissions: `chmod 755 assets/uploads`

### Step 3: Configuration
Open `db.php` and verify settings:
```php
$username = "root";           // Your MySQL username
$password = "";               // Your MySQL password  
$dbname = "internship_db";    // Database name
```

### Step 4: Test the Application
1. Go to `http://localhost/your-folder/index.php`
2. Click "Register" and create an account
3. Login with your credentials
4. Upload a profile picture

### Step 5: Admin Access
Login with the default admin account:
- Email: `admin@example.com`
- Password: `Admin@123`

⚠️ **IMPORTANT:** Change this password immediately!

---

## 📁 File Structure

```
your-project/
├── config.php              ← Security settings
├── db.php                  ← Database connection
├── index.php               ← Homepage
├── login.php               ← Login page
├── register.php            ← Registration
├── dashboard.php           ← User dashboard
├── admin_dashboard.php     ← Admin panel
├── edit_profile.php        ← Edit profile
├── edit_user.php           ← Admin: edit users
├── delete_user.php         ← Admin: delete users
├── about.php               ← About page
├── contact.php             ← Contact page
├── projects.php            ← Projects page
├── logout.php              ← Logout handler
├── checkUser.php           ← AJAX email check
├── auth.js                 ← Frontend validation
├── setup.sql               ← Database setup
├── .htaccess               ← Security rules
├── README.md               ← Full documentation
├── SECURITY_AUDIT.md       ← Security details
└── assets/
    └── uploads/            ← Profile pictures (create this!)
```

---

## ✅ Verification Checklist

After installation, test these:

- [ ] Can access homepage
- [ ] Can register new user
- [ ] Email validation works
- [ ] Can login
- [ ] Can upload profile picture
- [ ] Can edit profile
- [ ] Admin can access admin panel
- [ ] Admin can edit users
- [ ] Admin can delete users (not self)
- [ ] Logout works

---

## 🔒 Security Features Included

✅ SQL Injection Protection (prepared statements)
✅ CSRF Protection (tokens on all forms)
✅ XSS Prevention (output escaping)
✅ Secure File Uploads (validation + sanitization)
✅ Password Hashing (bcrypt)
✅ Session Security (httponly, samesite)
✅ Input Validation (server-side)
✅ Security Headers (.htaccess)

---

## 🐛 Common Issues

**"Database connection failed"**
→ Check db.php credentials and ensure MySQL is running

**"Cannot upload files"**
→ Create `assets/uploads/` folder with write permissions

**"CSRF token error"**
→ Clear browser cookies and try again

**"Page not found"**
→ Check your web server is running and URL is correct

---

## 📚 Additional Documentation

- **README.md** - Full installation guide
- **SECURITY_AUDIT.md** - Detailed security analysis
- **CHANGES.md** - Before/after comparisons

---

## 🆘 Need Help?

1. Check the README.md for detailed instructions
2. Review SECURITY_AUDIT.md for security details
3. Check PHP error logs for specific errors
4. Verify all prerequisites are met

---

## 🎯 What's Next?

After basic setup:
1. Change default admin password
2. Customize the design (add your style.css)
3. Add your projects to projects.php
4. Update about.php with your information
5. Test all features thoroughly
6. Deploy to production (with HTTPS!)

---

## ⚠️ Production Deployment

Before going live:
1. ✅ Enable HTTPS
2. ✅ Change all default passwords
3. ✅ Update db.php with production credentials
4. ✅ Set `session.cookie_secure = 1` in config.php
5. ✅ Disable error display (log only)
6. ✅ Test all features
7. ✅ Set up regular backups

---

**Current Version:** 2.0 (Secure)
**Last Updated:** February 15, 2026
**Status:** Production Ready ✅
