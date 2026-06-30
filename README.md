# RentEase — Multi-Item Rental System
### HNDIT Final Year Project

A full-featured web-based rental platform built with **PHP + MySQL + HTML/CSS/JS** on XAMPP.

---

## 🚀 Quick Setup (XAMPP)

### 1. Copy project files
```
Place the entire `rental-system/` folder inside:
C:\xampp\htdocs\rental-system\
```

### 2. Start XAMPP
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**

### 3. Import the database
1. Open your browser → go to `http://localhost/phpmyadmin`
2. Click **Import** tab
3. Choose file: `rental-system/database.sql`
4. Click **Go**

### 4. Configure database connection
Edit `includes/db.php` if your MySQL credentials differ:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'rental_system');
define('DB_USER', 'root');
define('DB_PASS', '');          // default XAMPP has no password
```

### 5. Launch the app
Open your browser → `http://localhost/rental-system/`

---

## 🔐 Default Login Credentials

| Role  | Email              | Password    |
|-------|--------------------|-------------|
| Admin | admin@rental.com   | Admin@1234  |
| User  | Register new account at /register.php |

---

## 📁 Project File Structure

```
rental-system/
│
├── index.php               → Homepage — browse & search items
├── login.php               → User login
├── register.php            → New user registration
├── logout.php              → Session destroy & redirect
├── item.php                → Item detail + booking form
├── my-bookings.php         → User booking history & cancel
├── profile.php             → User profile & password change
├── 404.php                 → Custom error page
├── database.sql            → Full MySQL schema + seed data
├── .htaccess               → Apache security rules
│
├── includes/
│   ├── db.php              → PDO connection + helper functions
│   ├── header.php          → Navbar + HTML <head> partial
│   └── admin-sidebar.php   → Admin sidebar nav partial
│
├── admin/
│   ├── dashboard.php       → KPI stats + Chart.js analytics
│   ├── bookings.php        → Approve/Reject/Return bookings
│   ├── items.php           → Add/Edit/Delete rental items
│   ├── categories.php      → Manage item categories
│   ├── users.php           → Manage registered users
│   ├── payments.php        → Payment tracking
│   └── reports.php         → Full analytics & charts
│
├── api/
│   └── check-availability.php  → AJAX endpoint for date checking
│
├── assets/
│   ├── css/style.css       → Full custom CSS (dark editorial theme)
│   └── js/main.js          → Availability checker, modals, filters
│
└── uploads/
    └── items/              → Uploaded item images (auto-created)
```

---

## ✅ Features Implemented

### User Module
- [x] Secure registration with password hashing (bcrypt)
- [x] Login / logout with PHP sessions
- [x] Browse all rental items
- [x] Search items by name/description
- [x] Filter items by category
- [x] Live availability checker (AJAX — no page reload)
- [x] Rental price auto-calculation by date range
- [x] Place booking with notes
- [x] Cancel pending/approved bookings
- [x] View full booking history with status
- [x] User profile management + password change
- [x] Notification badge for unread notifications

### Admin Module
- [x] Protected admin panel (role-based access control)
- [x] Dashboard with KPI stats + Chart.js charts
- [x] Category management (add / edit / delete)
- [x] Item management with image upload (jpg/png/webp)
- [x] Approve or reject bookings
- [x] Process item returns with late penalty calculation
- [x] User management (view, promote to admin, delete)
- [x] Payment tracking (mark as paid)
- [x] Reports page with monthly revenue, volume & status charts

### Booking Engine
- [x] Conflict-free availability checking (SQL-based)
- [x] Prevents double bookings for same dates
- [x] Automatic total price = days × daily rate
- [x] 5 booking statuses: Pending → Approved/Rejected → Returned/Cancelled
- [x] Late return penalty at 1.5× daily rate per late day
- [x] In-app notifications (admin + user)
- [x] Booking records with full audit trail

### Database
- [x] Tables: users, categories, items, bookings, payments, notifications
- [x] Foreign key constraints with cascading deletes
- [x] Role-based access: admin / user
- [x] Sample seed data (5 categories, 10 items, 1 admin)

---

## 🗄️ Database Schema

| Table         | Key Fields |
|---------------|-----------|
| users         | id, full_name, email, password_hash, phone, role |
| categories    | id, name, slug, description, icon |
| items         | id, category_id, name, description, price_per_day, deposit, image_path, status |
| bookings      | id, user_id, item_id, start_date, end_date, total_days, total_price, status, late_penalty |
| payments      | id, booking_id, amount, method, status, paid_at |
| notifications | id, user_id, message, is_read |

---

## 🔒 Security Features
- Passwords hashed with `password_hash()` (bcrypt, cost 12)
- All user inputs sanitized with `htmlspecialchars()`
- PDO prepared statements — SQL injection protected
- Role check on every admin page (`requireAdmin()`)
- `.htaccess` blocks directory listing and sensitive file access
- Session-based authentication

---

## 🛠 Technology Stack
| Layer    | Technology         |
|----------|--------------------|
| Frontend | HTML5, CSS3, JavaScript (Vanilla) |
| Backend  | PHP 8.x            |
| Database | MySQL 8.x          |
| Server   | Apache (XAMPP)     |
| Charts   | Chart.js 4.4       |
| Icons    | Font Awesome 6.5   |
| Fonts    | Playfair Display + DM Sans (Google Fonts) |

---

## 📖 Academic Information
- **Project Type:** HNDIT Final Year Project
- **System Name:** RentEase — Multi-Item Rental System
- **Modules:** User · Admin · Booking Management · Reporting
