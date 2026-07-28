# RentWise - Equipment Rental Management System

RentWise is a professional, web-based Equipment Rental Management System designed using a clean, custom Model-View-Controller (MVC) architecture in PHP. The platform provides a rich storefront experience for customers to discover and book gear, combined with a comprehensive administrative panel for managing stock, booking approvals, payments, custom fines, case closures, and super-admin override request pipelines.

---

## 🔑 Default Seeded Accounts

| Role | Email | Password | Purpose |
|:---|:---|:---|:---|
| **Super Admin** | `superadmin@rentwise.com` | `admin123` | Approves / Rejects case reopening requests. |
| **Admin** | `admin@rentwise.com` | `admin123` | Manages stock, bookings, closes cases, logs payments/fines. |
| **Customer** | `john@gmail.com` | `123456` | Searches catalog, requests multi-item rentals, views invoices. |

---

## 🛠️ Architecture & System Structure

RentWise is structured as follows:

```mermaid
graph TD
    A[Public Root / index.php] --> B[Core Engine / core.php]
    B --> C[Router]
    C --> D[Controllers]
    D --> E[Models / Database Access]
    D --> F[Views / HTML UI]
    E --> G[(MySQL Database)]
```

### 1. File Directories & Key Subdirectories
- **`app/`**: Contains the core backend logic, helper files, model layer, views, and controllers.
  - **`app/config/config.php`**: Global definitions including database Host/User/Pass/Name credentials and URL routing directories.
  - **`app/controllers/`**: Standard endpoint managers:
    - `HomeController.php`: Homepage catalogs, item info widget displays, and static views.
    - `UsersController.php`: Handles registration, login inputs, and session settings.
    - `BookingsController.php`: Core user-facing booking operations, duration checks, and cost estimations.
    - `AdminController.php`: Complete management logic for dashboards, stock editing, payment receipting, setting fines, and Super-Admin request logs.
  - **`app/models/`**: Object models executing prepared SQL statements:
    - `User.php`: Customer and admin user registry and authentication.
    - `Equipment.php`: Catalog stock summaries and itemized inventory CRUD operations.
    - `Booking.php`: Availability checks, status updates, partial payment registers, fine actions, and reopening requests.
  - **`app/views/`**: PHP templates organized by layout blocks (`inc/header.php`, `inc/footer.php`) and component sections (`admin/`, `bookings/`, `equipment/`, `users/`).
- **`public/`**: Publicly accessible web elements including compiled scripts (`js/main.js`), clean styles (`css/style.css`), and uploaded file directories.

---

## 💾 Database Schema

The database `rentwise_db` contains the following relational tables:

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : places
    EQUIPMENT ||--o{ EQUIPMENT_ITEMS : contains
    EQUIPMENT ||--o{ BOOKINGS : targets
    BOOKINGS ||--o{ BOOKING_ITEMS : locks
    EQUIPMENT_ITEMS ||--o{ BOOKING_ITEMS : maps
    BOOKINGS ||--o{ PAYMENTS : records
    BOOKINGS ||--o{ REOPEN_REQUESTS : requests
```

1. **`users`**: Customer registry and security access profiles.
   - Columns: `id`, `name`, `email`, `password`, `role` (`'customer'`, `'admin'`, `'superadmin'`), `phone`, `address`, `created_at`.
2. **`equipment`**: Catalog specifications list.
   - Columns: `id`, `name`, `category`, `description`, `rental_rate`, `image_path`, `created_at`.
3. **`equipment_items`**: Physical inventory items tracking.
   - Columns: `id`, `equipment_id`, `item_code` (Unique physical code), `status` (`'available'`, `'rented'`, `'maintenance'`), `created_at`.
4. **`bookings`**: Booking logs and financial summary.
   - Columns: `id`, `user_id`, `equipment_id`, `start_date`, `end_date`, `total_price`, `quantity`, `extra_charges` (Unexpected fines), `extra_charges_reason` (`'None'`, `'damaging'`, `'late-returning'`, `'stolen'`, `'other'`), `extra_charges_notes`, `status` (`'pending'`, `'approved'`, `'rejected'`, `'rented'`, `'returned'`, `'cancelled'`), `payment_status` (`'pending'`, `'partial'`, `'paid'`), `is_closed` (TINYINT case lock), `created_at`.
5. **`booking_items`**: Junction table mapping bookings to physical locked items.
   - Columns: `booking_id`, `equipment_item_id`.
6. **`payments`**: Records of individual payments.
   - Columns: `id`, `booking_id`, `amount`, `payment_method`, `payment_date`.
7. **`reopen_requests`**: Audits requests for unlocking closed cases.
   - Columns: `id`, `booking_id`, `reason` (Justification text), `status` (`'pending'`, `'approved'`, `'rejected'`), `created_at`.

---

## ✨ Features Checklist

### 💻 Customer Storefront Features
- **Dynamic eye toggle visibility** on password and confirm password fields in [register.php](file:///c:/xampp/htdocs/RentWise/app/views/users/register.php) to easily check input spelling.
- **Inventory breakdown widgets** on details pages displaying: total items, available items, rented items, and under-maintenance items.
- **Multi-unit rental bookings** permitting customers to choose multiple items of the same gear (capped at currently available quantities).
- **Interactive JS cost estimators** on details pages dynamically calculating `Rental Rate * Days * Quantity` before submission.
- **Detailed billing sheets** showing base price, extra fines, grand totals, payments logged, and net remaining balance.
- **Applied Actions & Fines Warning Notice alerts** notifying users if they have been fined, giving reasons and notes.

### 🛡️ Administrative Console Features
- **Overview Dashboard**: Graphical summaries mapping active rentals, pending approvals, monthly earnings charts (via Chart.js), and quick metrics.
- **Stock & Physical Item Tracker**: Modals to list physical codes (e.g. `#EQ-ITM-0001`) and manually toggle item states between `available` and `maintenance`.
- **Edit status & Payment Dropdowns**: Clean select dropdowns in the table list on [bookings.php](file:///c:/xampp/htdocs/RentWise/app/views/admin/bookings.php) to update statuses instantly.
- **Distinct Payment Methods**: Lists all cash/card payment types recorded for each rental in the payment cell.
- **Audit Logs Print PDF**: Preconfigured filters to search records by duration (start date/end date) and a print command trigger styled to produce clean report layouts.
- **Record Pay Validation**: Enforces validations on recording payments so receipted cash cannot exceed the remaining balance.
- **Closed Case Lockdown**: Option to completely close a booking. Doing so locks details on both views, disabling editing.
- **Request Reopening Modal**: Pre-fills locked super-admin email (`superadmin@rentwise.com`) and complete booking specifications in a disabled dialog grid. Prompts the admin to write a reopening justification.

### 👑 Super-Admin Requests Dashboard
- **Reopen Auditing Control Panel**: Dedicated dashboard panel accessible only to `superadmin` logins.
- Displays request logs, pre-filled closed booking parameters, and detailed justification summaries.
- Allows one-click **Approval** (instantly sets `is_closed = 0`, unlocking edit controls for standard admins) or **Rejection** (retains lockdown state).

---

## 🚦 Installation & Setup Guide

### 1. Prerequisites
- **Web Server**: Apache server (e.g. via XAMPP, WampServer).
- **Runtime**: PHP 7.4 or higher.
- **Database**: MySQL / MariaDB server.

### 2. Deployment Steps
1. Clone / Copy the project codebase into your Apache document root:
   ```bash
   c:\xampp\htdocs\RentWise
   ```
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and create a new database:
   ```sql
   CREATE DATABASE rentwise_db;
   ```
3. Import the database layout. Select `rentwise_db`, click **Import**, choose the `database.sql` file from the project root, and click **Go**.
4. Verify database parameters inside [config.php](file:///c:/xampp/htdocs/RentWise/app/config/config.php):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'rentwise_db');
   define('URLROOT', 'http://localhost/RentWise');
   ```
5. Open your browser and navigate to the storefront home:
   ```bash
   http://localhost/RentWise
   ```
