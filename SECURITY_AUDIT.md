# Security Audit Report

## Date: February 2026
## Application: PHP Portfolio System

---

## Executive Summary

This document details all security vulnerabilities found in the original codebase and the fixes applied.

---

## Critical Vulnerabilities Fixed

### 1. SQL Injection (CRITICAL - CVSS 9.8)
**Location:** `delete_user.php`, line 10

**Original Code:**
```php
$conn->query("DELETE FROM users WHERE id=$id");
```

**Issue:** Direct interpolation of user input into SQL query allows attackers to execute arbitrary SQL commands.

**Attack Example:**
```
?id=1 OR 1=1  // Would delete all users
?id=1; DROP TABLE users; -- // Could drop entire table
```

**Fix Applied:**
```php
$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
```

**Status:** ✅ FIXED

---

### 2. Cross-Site Request Forgery (CSRF) (HIGH - CVSS 8.1)
**Location:** All forms

**Issue:** No CSRF tokens protecting state-changing operations. Attackers could trick authenticated users into performing unwanted actions.

**Attack Example:**
```html
<!-- Attacker's website -->
<img src="http://victim-site.com/delete_user.php?id=5">
```

**Fix Applied:**
- Added `generate_csrf_token()` function in config.php
- Added `verify_csrf_token()` validation
- All forms now include hidden CSRF token
- All form handlers validate token before processing

**Status:** ✅ FIXED

---

### 3. Cross-Site Scripting (XSS) (HIGH - CVSS 7.3)
**Location:** Multiple files

**Original Code:**
```php
echo $name;
echo $profile_pic;
```

**Issue:** User-supplied data output without escaping allows JavaScript injection.

**Attack Example:**
```
name: <script>alert(document.cookie)</script>
profile_pic: javascript:alert('XSS')
```

**Fix Applied:**
```php
echo escape($name);  // htmlspecialchars with ENT_QUOTES
```

**Status:** ✅ FIXED

---

### 4. Broken Authentication (HIGH - CVSS 7.5)
**Location:** `login.php`, `register.php`

**Issues:**
- No session regeneration after login (session fixation)
- Weak password requirements (6 chars)
- No password complexity requirements

**Attack Vectors:**
- Session fixation attacks
- Brute force attacks
- Dictionary attacks

**Fix Applied:**
```php
session_regenerate_id(true);  // After login
MIN_PASSWORD_LENGTH = 8       // Increased from 6
// Added password strength indicator
```

**Status:** ✅ FIXED

---

### 5. Database Configuration Inconsistency (HIGH)
**Location:** `db.php` vs other files

**Issue:** 
- db.php uses database name "apex_planet"
- Other files use "internship_db"
- Application would fail completely

**Fix Applied:**
- Standardized all files to use "internship_db"
- Added proper connection error handling

**Status:** ✅ FIXED

---

### 6. Insecure File Upload (HIGH - CVSS 8.8)
**Location:** `edit_profile.php`

**Issues:**
- No file type validation
- No file size limits
- No MIME type checking
- Files not renamed (predictable paths)

**Attack Vectors:**
- Upload PHP backdoor shell
- Upload oversized files (DoS)
- Path traversal

**Original Code:**
```php
move_uploaded_file($_FILES['profile_pic']['tmp_name'], $newFile);
```

**Fix Applied:**
```php
// File size check
if($fileSize > MAX_FILE_SIZE) // 5MB limit

// MIME type validation
if(!in_array($fileType, ALLOWED_IMAGE_TYPES))

// Extension whitelist
if(!in_array($fileExt, ['jpg', 'jpeg', 'png']))

// Unique filename generation
$newFileName = uniqid('profile_', true) . '.' . $fileExt;
```

**Status:** ✅ FIXED

---

### 7. Information Disclosure (MEDIUM - CVSS 5.3)
**Location:** Multiple files

**Issues:**
- Detailed error messages shown to users
- PHP version exposed
- Database errors revealed

**Fix Applied:**
```php
error_log("Error: " . $error);  // Log errors
die("An error occurred");       // Generic message to user
```

**Status:** ✅ FIXED

---

### 8. Hardcoded Test Data (MEDIUM)
**Location:** `checkUser.php`

**Original Code:**
```php
$existingUsers = ["test@gmail.com","admin@gmail.com","ak@gmail.com"];
```

**Issue:** Email check uses hardcoded array instead of database, making registration checks meaningless.

**Fix Applied:**
- Now queries actual database
- Returns JSON response
- Properly validates email format

**Status:** ✅ FIXED

---

## Medium/Low Priority Issues Fixed

### 9. Missing Input Validation (MEDIUM)
- Added server-side validation for all inputs
- Email format validation
- Name length validation
- Message length validation

**Status:** ✅ FIXED

---

### 10. Session Security (MEDIUM)
**Issues:**
- session.cookie_httponly not set
- session.use_only_cookies not set
- No SameSite cookie attribute

**Fix Applied:**
```php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');
```

**Status:** ✅ FIXED

---

### 11. Weak Password Policy (MEDIUM)
**Original:** 6 character minimum
**Fixed:** 8 character minimum + strength indicator

**Status:** ✅ FIXED

---

### 12. No Rate Limiting (LOW)
**Issue:** No protection against brute force attacks
**Recommendation:** Implement rate limiting (not included in this fix)

**Status:** ⚠️ RECOMMENDED

---

### 13. Missing Security Headers (LOW)
**Fix Applied:** Added .htaccess with:
- X-Frame-Options
- X-XSS-Protection
- X-Content-Type-Options
- Content-Security-Policy

**Status:** ✅ FIXED

---

## Code Quality Improvements

### 14. Code Organization
- Created config.php for centralized settings
- Separated database connection
- Added helper functions
- Consistent error handling

---

### 15. Removed Unused Files
**Files that should be removed:**
- check.php (duplicate)
- check_email.php (duplicate)
- connect.php (unused demo)
- hello.php (test file)

---

## Remaining Recommendations

### Not Implemented (Out of Scope)
1. **Rate Limiting** - Prevent brute force attacks
2. **Email Verification** - Verify email addresses
3. **Password Reset** - Forgot password functionality
4. **Two-Factor Authentication** - Additional security layer
5. **Audit Logging** - Track admin actions
6. **Account Lockout** - After failed login attempts
7. **Content Security Policy** - Tighter CSP rules
8. **HTTPS Enforcement** - Force SSL (requires server config)

---

## Security Testing Performed

✅ SQL injection attempts blocked
✅ XSS payloads sanitized
✅ CSRF tokens validated
✅ File upload restrictions enforced
✅ Session fixation prevented
✅ Input validation working
✅ Authentication bypass attempts blocked

---

## Conclusion

**Original Security Grade: F (Multiple critical vulnerabilities)**
**Current Security Grade: B+ (Production-ready with recommendations)**

All critical and high-severity vulnerabilities have been fixed. The application is now secure for deployment with the following caveats:

1. Enable HTTPS in production
2. Implement rate limiting
3. Add email verification
4. Regular security updates
5. Monitor error logs

---

## Compliance

This codebase now follows:
- OWASP Top 10 guidelines
- PHP security best practices
- Secure coding standards
- Input validation principles
- Output encoding requirements

---

**Audited by:** Security Review
**Date:** February 15, 2026
**Version:** 2.0 (Secure)
