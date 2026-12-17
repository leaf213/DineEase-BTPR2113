# 🍽️ DineEase — Online Food Pre-Order and Collection Management System

> **Southern University College** | **BTPR2113 Web Development** (Semester C, 2026)  
> Non-Written Final Assessment — Group Project

DineEase is a database-driven web application designed for restaurants to manage online food pre-orders, pickup collections, and table reservations. The system combines **Native PHP + MySQL** (user authentication, menu browsing, and pickup order CRUD) with a **Laravel 13 MVC** module (table reservation management), styled using **Bootstrap 5** for full responsiveness across all devices.

---

## 🛠️ Tech Stack

* **Front-End:** HTML5, CSS3, Bootstrap 5 (Responsive Design)
* **Native Back-End:** PHP 8.x (PDO, Session Authentication, Server-side Validation)
* **MVC Framework Module:** PHP Laravel 13 (`Reservation` Module)
* **Database:** MySQL 8.0 (`dineease_db`, `utf8mb4`)
* **Local Environment:** Laragon / XAMPP + Composer

---

## 👥 Team Members & Roles

| Role | Name | Student ID | Development Branch |
| :--- | :--- | :--- | :--- |
| **Project Leader** | *(Yeah Jiah Xuan)* | *(B250035A)* | `main` (Review & Merge) |
| **System Analyst** | *(Your Name)* | *(Student ID)* | Documentation & Testing |
| **Database Designer** | *(Your Name)* | *(Student ID)* | `feat/database` |
| **Front-End Developer** | *(Your Name)* | *(Student ID)* | `feat/frontend` |
| **Back-End Developer** | *(Your Name)* | *(Student ID)* | `feat/backend-php` |
| **Laravel MVC Developer** | *(Your Name)* | *(Student ID)* | `feat/laravel-reservation` |

---

## 📂 Project Structure

```text
DineEase-BTPR2113/
├── dineease/                     # Native PHP main application
│   ├── config/db.php             # PDO database connection file
│   ├── includes/                 # Reusable header, footer, and flash messages
│   ├── actions/                  # POST form handlers (Login, CRUD operations)
│   ├── assets/                   # CSS styles, scripts, and images
│   └── *.php                     # Core pages (index, menu, login, dashboard, etc.)
├── laravel_reservation/          # Standalone Laravel 13 MVC module
│   ├── app/Models/Reservation.php
│   ├── app/Http/Controllers/ReservationController.php
│   └── resources/views/reservations/
├── Database/
│   └── GroupName.sql             # Database schema and initial seed data
└── README.md
```

---

## 🚀 Local Setup Guide

### 1. Clone the Repository
Navigate to your local server root directory (`www/` for Laragon or `htdocs/` for XAMPP) and run:
```bash
git clone https://github.com/your-username/DineEase-BTPR2113.git
cd DineEase-BTPR2113
```

### 2. Import the MySQL Database
1. Start your local **Apache** and **MySQL** services, then open **phpMyAdmin**.
2. Create a new database named **`dineease_db`** (Collation: `utf8mb4_unicode_ci`).
3. Select `dineease_db`, click **Import**, choose `Database/GroupName.sql`, and execute it.
4. Verify that the database credentials in `dineease/config/db.php` match your local setup (default: `root` with an empty password).

### 3. Run the Native PHP Application
Open your browser and navigate to:
```text
http://localhost/DineEase-BTPR2113/dineease/
```
*(If the `dineease` folder is placed directly inside your server root, visit `http://localhost/dineease/`)*

### 4. Configure and Run the Laravel 13 Module
Open a terminal, navigate to the `laravel_reservation` directory, and run:
```bash
cd laravel_reservation

# 1. Install PHP dependencies
composer install

# 2. Copy the environment configuration file
cp .env.example .env

# 3. Generate the application key
php artisan key:generate
```

Open `laravel_reservation/.env` and update the database settings to point to `dineease_db`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dineease_db
DB_USERNAME=root
DB_PASSWORD=
```

Start the Laravel development server:
```bash
php artisan serve
```

Access the Reservation module in your browser at:
```text
http://localhost:8000/reservations
```

---

## 🔑 Default Test Accounts

*(Update these credentials once the database seed data is finalized)*
* **Admin:** `admin@dineease.com` / `admin123`
* **Customer:** `customer@dineease.com` / `customer123`

---

## 🤝 Git Collaboration Guidelines

1. **Do not push directly to `main`.** Always work on your assigned `feat/*` branch.
2. Pull the latest changes before starting your daily work: `git pull origin main`.
3. Once a feature is complete, push your branch and open a **Pull Request (PR)** on GitHub for the Project Leader to review and merge.
