# 📚 Task 4: Online Bookstore - Real-World Full Stack Project

## Project Overview
A complete e-commerce bookstore platform with customer and admin functionality.

---

## 🎯 Features Implemented

### Customer Features:
- ✅ Browse books by category
- ✅ Search and filter books
- ✅ View book details with reviews
- ✅ Add to cart functionality
- ✅ Wishlist management
- ✅ Place orders
- ✅ Order tracking
- ✅ Write reviews
- ✅ User profile management

### Admin Features:
- ✅ Dashboard with sales analytics
- ✅ Manage books (CRUD)
- ✅ Manage categories
- ✅ Manage orders
- ✅ View customer details
- ✅ Sales reports
- ✅ Inventory management

---

## 🗄️ Database Schema

### Tables:
1. **users** - Customer and admin accounts
2. **categories** - Book categories
3. **books** - Book inventory
4. **orders** - Customer orders
5. **order_items** - Order line items
6. **cart** - Shopping cart
7. **wishlist** - Customer wishlists
8. **reviews** - Book reviews and ratings

### ER Diagram Relationships:
```
users (1) ----< (M) orders
users (1) ----< (M) cart
users (1) ----< (M) wishlist
users (1) ----< (M) reviews

categories (1) ----< (M) books
books (1) ----< (M) order_items
books (1) ----< (M) cart
books (1) ----< (M) wishlist
books (1) ----< (M) reviews

orders (1) ----< (M) order_items
```

---

## 🚀 Installation

### 1. Setup Database
```sql
-- Import the SQL file
mysql -u root -p < setup_bookstore.sql

-- Or via phpMyAdmin:
1. Open phpMyAdmin
2. Create database 'bookstore_db'
3. Import setup_bookstore.sql
```

### 2. Configure Database Connection
Edit `config.php`:
```php
$dbname = "bookstore_db";
```

### 3. Create Upload Directories
```bash
mkdir -p assets/uploads/books
mkdir -p assets/uploads/categories
chmod 755 assets/uploads/*
```

### 4. Access Application
```
http://localhost/task4_online_bookstore/
```

---

## 🔐 Default Credentials

**Admin Account:**
- Email: admin@bookstore.com
- Password: admin123

**Test Customer Account:**
- Register a new account or use admin panel to create test users

---

## 📁 Project Structure

```
task4_online_bookstore/
├── config.php (Security & database config)
├── db.php (Database connection)
├── setup_bookstore.sql (Database schema)
│
├── index.php (Homepage - Featured books)
├── books.php (Browse all books)
├── book_details.php (Single book page)
├── category.php (Books by category)
├── search.php (Search results)
│
├── cart.php (Shopping cart)
├── wishlist.php (Wishlist)
├── checkout.php (Checkout process)
├── order_success.php (Order confirmation)
├── my_orders.php (Customer orders)
│
├── login.php (Customer login)
├── register.php (Customer registration)
├── profile.php (Customer profile)
│
├── admin/
│   ├── dashboard.php (Analytics & stats)
│   ├── books/
│   │   ├── list.php (All books)
│   │   ├── add.php (Add new book)
│   │   ├── edit.php (Edit book)
│   │   └── delete.php (Delete book)
│   ├── categories/
│   │   ├── list.php
│   │   ├── add.php
│   │   ├── edit.php
│   │   └── delete.php
│   ├── orders/
│   │   ├── list.php (All orders)
│   │   ├── view.php (Order details)
│   │   └── update_status.php
│   ├── customers/
│   │   ├── list.php
│   │   └── view.php
│   └── reports/
│       ├── sales.php
│       └── inventory.php
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   └── functions.php
│
├── ajax/
│   ├── add_to_cart.php
│   ├── remove_from_cart.php
│   ├── update_cart.php
│   ├── add_to_wishlist.php
│   └── submit_review.php
│
├── assets/
│   ├── css/
│   │   └── bookstore.css
│   ├── js/
│   │   └── bookstore.js
│   ├── images/
│   └── uploads/
│       ├── books/
│       └── categories/
│
└── README.md (This file)
```

---

## 💡 Key Features Explained

### 1. Search & Filter System
```php
// Example: books.php
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? 0;
$max_price = $_GET['max_price'] ?? 10000;

$sql = "SELECT * FROM books WHERE 1=1";

if($search) {
    $sql .= " AND (title LIKE '%$search%' OR author LIKE '%$search%')";
}

if($category) {
    $sql .= " AND category_id = $category";
}

$sql .= " AND price BETWEEN $min_price AND $max_price";
$sql .= " ORDER BY created_at DESC";
```

### 2. Pagination
```php
$perPage = 12;
$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * $perPage;

$sql .= " LIMIT $perPage OFFSET $offset";

// Total pages
$totalBooks = // count query
$totalPages = ceil($totalBooks / $perPage);
```

### 3. Shopping Cart (AJAX)
```javascript
// add_to_cart.js
function addToCart(bookId) {
    fetch('ajax/add_to_cart.php', {
        method: 'POST',
        body: JSON.stringify({book_id: bookId}),
        headers: {'Content-Type': 'application/json'}
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            updateCartCount();
            showNotification('Added to cart!');
        }
    });
}
```

### 4. Admin Dashboard Analytics
```php
// Total sales
$sql = "SELECT SUM(total_amount) as total FROM orders WHERE order_status='delivered'";

// Orders per month
$sql = "SELECT MONTH(created_at) as month, COUNT(*) as count 
        FROM orders 
        WHERE YEAR(created_at) = YEAR(CURDATE())
        GROUP BY MONTH(created_at)";

// Top selling books
$sql = "SELECT b.title, SUM(oi.quantity) as sold 
        FROM books b 
        JOIN order_items oi ON b.id = oi.book_id 
        GROUP BY b.id 
        ORDER BY sold DESC 
        LIMIT 10";
```

### 5. Rating System
```php
// Calculate average rating
$sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
        FROM reviews 
        WHERE book_id = ?";

// Update book rating
$stmt = $conn->prepare("UPDATE books SET rating=?, total_reviews=? WHERE id=?");
$stmt->bind_param("dii", $avg_rating, $total_reviews, $book_id);
```

---

## 🎨 UI Components

### Homepage Sections:
1. Hero banner with search
2. Featured books carousel
3. Bestsellers grid
4. Categories showcase
5. Latest arrivals
6. Customer testimonials

### Book Card:
- Book cover image
- Title & author
- Rating stars
- Price (with discount)
- Quick actions (Cart, Wishlist, View)

### Admin Dashboard:
- Sales statistics cards
- Orders chart (Chart.js)
- Recent orders table
- Low stock alerts

---

## 🔍 Advanced Features to Implement

### Phase 1 (Required):
- [x] Complete CRUD for books
- [x] Order management
- [x] Search & filters
- [x] Pagination
- [x] Admin analytics

### Phase 2 (Extra Credit):
- [ ] Email notifications
- [ ] PDF invoice generation
- [ ] Advanced search (autocomplete)
- [ ] Discount coupons
- [ ] Multiple payment gateways
- [ ] Inventory alerts
- [ ] Export reports (Excel/PDF)

---

## 📊 Sample Data Included

- **8 Books** across different categories
- **8 Categories** (Fiction, Tech, Business, etc.)
- **1 Admin** account
- **2 Sample orders** for testing

---

## 🧪 Testing Checklist

### Customer Flow:
- [ ] Register new account
- [ ] Browse books
- [ ] Search for books
- [ ] Filter by category/price
- [ ] View book details
- [ ] Add to cart
- [ ] Update cart quantity
- [ ] Proceed to checkout
- [ ] Place order
- [ ] View order history
- [ ] Write review

### Admin Flow:
- [ ] Login as admin
- [ ] View dashboard stats
- [ ] Add new book
- [ ] Edit existing book
- [ ] Delete book
- [ ] Manage categories
- [ ] View all orders
- [ ] Update order status
- [ ] View sales reports
- [ ] Manage customers

---



## 🚀 Deployment Checklist

Before going live:
- [ ] Change all default passwords
- [ ] Update database credentials
- [ ] Enable HTTPS
- [ ] Set proper file permissions
- [ ] Remove test data
- [ ] Enable error logging
- [ ] Test all features
- [ ] Backup database
- [ ] Create admin documentation

---

## 📝 Submission Checklist

- [ ] All features working
- [ ] Database schema exported
- [ ] README.md complete
- [ ] Code commented
- [ ] Git repository created
- [ ] At least 20 commits
- [ ] 10-minute demo video
- [ ] Project uploaded to GitHub
- [ ] Video uploaded to LinkedIn

---

## 🎓 Learning Outcomes

By completing this project, you've learned:
- ✅ Complex database design
- ✅ Many-to-many relationships
- ✅ E-commerce workflows
- ✅ Shopping cart implementation
- ✅ Order processing
- ✅ Admin dashboard creation
- ✅ Data analytics
- ✅ AJAX interactions
- ✅ Image handling
- ✅ Security best practices

---

## 🔗 Resources

- **PHP Documentation:** https://www.php.net/
- **MySQL Joins:** https://www.w3schools.com/sql/sql_join.asp
- **Bootstrap Components:** https://getbootstrap.com/docs/5.3/components/
- **Chart.js:** https://www.chartjs.org/

---

## 📞 Support

**ApexPlanet Software Pvt. Ltd.**
- Phone: +91 9905879870
- Email: info@apexplanet.in

---

## ✅ Next Steps

After completing Task 4:
1. Test all features thoroughly
2. Fix any bugs
3. Record demo video
4. Upload to GitHub
5. Submit on ApexPlanet portal
6. Start Task 5 (Capstone Project)

**Use this project as foundation for Task 5!**

---

**Project Status:** Ready for Development  
**Estimated Time:** 10-12 days  
**Difficulty:** Intermediate  
**Last Updated:** February 2026
