# Katsina Tourism Information & Booking Management System
**A case study of Katsina State, Northern Nigeria**

---

## 🚀 Quick Start (2 minutes)

### Option A — SQLite (Zero Config, Recommended for Testing)
1. Extract this folder into your web server root (e.g. `htdocs/` in XAMPP)
2. Open your browser and visit: `http://localhost/tourism/`
3. The database is **created automatically** — no setup needed
4. Login with: `admin@katsinatourism.gov.ng` / `admin123`

### Option B — MySQL (Recommended for Production)
1. Open **phpMyAdmin** → click **Import** → select `database/katsina_tourism.sql` → click Go
2. Open `includes/db.php` and set:
   ```php
   define('USE_MYSQL', true);
   define('DB_USER',   'your_mysql_username');
   define('DB_PASS',   'your_mysql_password');
   ```
3. Copy the `tourism/` folder into your web server root
4. Visit `http://localhost/tourism/`

---

## 📋 System Requirements
- PHP 7.4 or higher
- PDO extension (enabled by default in XAMPP/WAMP/LAMP)
- PDO SQLite extension (for SQLite mode — enabled by default)
- MySQL 5.7+ or MariaDB 10.3+ (for MySQL mode only)
- Web server: Apache or Nginx (XAMPP/WAMP/LAMP works perfectly)

---

## 🗂️ Project Structure

```
tourism/
│
├── index.php                  # Homepage
├── attractions.php            # Attractions listing & search
├── attraction-detail.php      # Single attraction page with reviews
├── hotels.php                 # Hotels listing & filters
├── packages.php               # Tour packages listing
├── package-detail.php         # Single package detail page
├── book.php                   # Booking form (hotel/attraction/package)
├── contact.php                # Contact form & FAQ
├── login.php                  # Login & registration
├── dashboard.php              # User booking dashboard
├── logout.php                 # Session logout
│
├── includes/
│   ├── db.php                 # Database config (MySQL + SQLite)
│   ├── functions.php          # Helper functions & session management
│   ├── header.php             # Navigation header template
│   └── footer.php             # Footer template
│
├── admin/
│   ├── index.php              # Admin dashboard with KPIs
│   ├── bookings.php           # Manage all bookings
│   ├── attractions.php        # Add/Edit/Delete attractions
│   ├── hotels.php             # Add/Edit/Delete hotels
│   ├── packages.php           # Add/Edit/Delete tour packages
│   ├── users.php              # View registered users
│   ├── messages.php           # Read/reply/delete contact messages
│   ├── reports.php            # Revenue & booking analytics
│   └── partials/
│       ├── admin-header.php   # Admin sidebar + topbar
│       └── admin-footer.php   # Admin closing tags
│
└── database/
    ├── katsina_tourism.sql    # MySQL dump (full schema + seed data)
    └── katsina_tourism.db     # SQLite file (auto-generated on first run)
```

---

## 🔐 Default Login Credentials

| Role  | Email | Password |
|-------|-------|----------|
| Admin | admin@katsinatourism.gov.ng | admin123 |

To create a tourist account, click **Register** on the login page.

---

## ✨ Features

### Public Website
- **Homepage** — Hero section, search bar, featured attractions, tour packages, hotels, stats, testimonials
- **Attractions** — Browse with search, category (Historical/Cultural/Nature/Adventure) and location filters
- **Attraction Detail** — Full info, visitor details, star rating, leave a review
- **Hotels** — Browse with star rating and price filters
- **Tour Packages** — All-inclusive packages with inclusions/exclusions, destination list
- **Package Detail** — Full itinerary breakdown with booking sidebar
- **Smart Booking Form** — Handles hotels, packages, and attraction visits; live price calculator
- **User Dashboard** — View personal bookings, history, and stats
- **Contact Page** — Contact form, office info, FAQ section
- **Login/Register** — Tabbed auth page

### Admin Panel
- **Dashboard** — KPI cards, revenue, recent bookings, quick actions
- **Bookings** — Full list, search/filter, inline status update dropdown
- **Attractions CRUD** — Add/Edit/Delete via modal, set featured
- **Hotels CRUD** — Add/Edit/Delete via modal, manage amenities
- **Tour Packages CRUD** — Add/Edit/Delete via modal, manage inclusions
- **Users** — View all registered tourists with booking counts
- **Messages** — Read, mark read, reply by email, delete
- **Reports** — Revenue by type, monthly overview, top attractions, top hotels

---

## 🗺️ Pre-loaded Data (Katsina State)

**10 Attractions:** Gobarau Minaret, Emirate Palace, Katsina Museum, Kusugu Well, Katsina Zoo,
Daura City Walls, Ingawa Forest Reserve, Dutsin-Ma Rock Formation, Katsina Central Mosque, Funtua Hub

**6 Hotels:** Presidential Hotel (5★), Grand Suites (4★), Dandali Guest House (3★),
Daura Heritage Inn (3★), Dutsin-Ma Lodge (3★), Zazzau Hotel (2★)

**6 Tour Packages:** Heritage Trail, Northern Adventure, Cultural Immersion,
Daura Day Trip, Eco-Nature Weekend, City Highlights

**7 Sample Bookings** + **7 Reviews** + **3 Contact Messages**

---

## 🛠️ Changing Database Mode

Open `includes/db.php` and change line 1:

```php
// For SQLite (default, zero-config):
define('USE_MYSQL', false);

// For MySQL (production):
define('USE_MYSQL', true);
```

---

## 📞 System Information
- **Project Title:** Tourism Information and Booking Management System
- **Case Study:** Katsina State, Northern Nigeria
- **Technology:** PHP, SQLite/MySQL, HTML5, CSS3, JavaScript
- **Admin Login:** admin@katsinatourism.gov.ng / admin123
