# 🌸 Lunara Spa - Laravel Edition

<div align="center">

**A Modern Full-Featured Spa Management & Booking Platform Built with Laravel**

[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![ECharts](https://img.shields.io/badge/Apache%20ECharts-5.5-AA344D?style=for-the-badge&logo=apache-echarts&logoColor=white)](https://echarts.apache.org/)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)

![Educational](https://img.shields.io/badge/Purpose-Educational%20Only-orange?style=for-the-badge)
![Not For Commercial Use](https://img.shields.io/badge/Commercial%20Use-Not%20Allowed-red?style=for-the-badge)

**🚀 Tech Highlights:** Laravel 10 • Eloquent ORM • Blade Templating • Laravel Sanctum • ToyyibPay API • ECharts • Migrations & Seeders • MVC Architecture

[Demo](#-screenshots) • [Features](#-features) • [Installation](#-installation) • [Documentation](#-documentation)

</div>

---

## 👨‍💻 About This Project

### 🎯 The Laravel Transformation Journey

This comprehensive spa booking and management system represents a **complete transformation** from pure PHP to Laravel framework, developed as a solo project in **September 2024** - just one month before I continued my degree at **UiTM Jasin**.

> **ℹ️ INSPIRATION:** This project is a Laravel reimplementation of my original pure PHP spa booking system. The **Lunara Spa logo and brand** were **created by me (Muhammad Ilyas Bin Amran)** as original work. All service category images are sourced from **Freepik**, **Unsplash**, and **Pexels.com** under their respective free licenses.

> **⚠️ DISCLAIMER:** This project is developed **for educational and learning purposes only**. This is a portfolio project to demonstrate technical skills and framework proficiency, and is not intended for commercial use.

---

## 📖 My Laravel Learning Story

### 💔 The PHP Struggle (February - July 2024)

During my internship at **Picrust IT Technologies**, I spent **4 months building the original Lunara Spa system in pure PHP**. While it was an incredible learning experience that taught me web fundamentals, I faced significant challenges:

- **🔥 Manual Code Everywhere**: Every single feature required building from scratch
- **📝 Boilerplate Overload**: Repetitive database connection code, validation logic, and routing
- **🐛 Security Concerns**: Manually implementing authentication, CSRF protection, and session management
- **🔄 No Structure**: Mixing HTML, PHP, and SQL in the same files made maintenance difficult
- **⏰ Time-Consuming**: Simple CRUD operations took hours to implement properly
- **🗄️ Database Headaches**: Writing raw SQL for every query and managing schema changes manually

I felt like I was **reinventing the wheel** for every feature. Testing was difficult, code reusability was poor, and I knew there had to be a better way.

### 💡 The Turning Point

One day, my mentor at Picrust IT Technologies sat me down and said:

> *"Ilyas, you've proven you can build from scratch. You understand the fundamentals. Now it's time to learn how professionals build applications efficiently. Learn Laravel."*

That conversation changed everything.

### 📚 The Laravel Learning Journey (August 2024)

I discovered **Laracasts** - specifically Jeffrey Way's comprehensive course: [Laravel 8 From Scratch](https://laracasts.com/series/laravel-8-from-scratch)

**My Learning Sprint:**
- **70 Episodes** of pure Laravel knowledge
- **12 Days** of intensive watching and coding along
- **Morning to night** learning sessions
- **Hands-on practice** with every concept

The course covered everything:
- Routing & Controllers
- Blade Templating Engine
- Database Migrations & Eloquent ORM
- Authentication with Laravel Sanctum
- Form Validation & CSRF Protection
- Relationships & Query Builder
- Middleware & Service Providers
- Artisan Commands
- And so much more...

### ⚡ The 14-Day Transformation (September 2024)

With my newfound Laravel knowledge, I challenged myself: **"Can I rebuild 4 months of PHP work in Laravel?"**

**The Result:** I rebuilt the entire Lunara Spa system in just **14 days** 🎉

**Timeline Breakdown:**
- **Days 1-2**: Project setup, migrations, models, and database seeding
- **Days 3-5**: Authentication system, role-based access control
- **Days 6-9**: Admin panel with CRUD operations for services, staff, customers
- **Days 10-12**: Booking system with calendar integration
- **Days 13-14**: Dashboard with analytics, charts, and final polishing

### 🚀 What Made Laravel 100x Faster

#### 1. **🎨 Blade Templating**
**Before (PHP):**
```php
<!-- Every page needed manual includes -->
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<div class="content">
    <?php foreach($services as $service): ?>
        <div><?php echo htmlspecialchars($service['name']); ?></div>
    <?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>
```

**After (Laravel Blade):**
```blade
@extends('layouts.admin')
@section('content')
    @foreach($services as $service)
        <div>{{ $service->name }}</div>
    @endforeach
@endsection
```

**Time Saved:** Component reusability, automatic XSS protection, cleaner syntax

---

#### 2. **🗄️ Migrations & Seeders**
**Before (PHP):**
```php
// Manually write and run SQL in phpMyAdmin
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    price DECIMAL(10,2),
    ...
);
// Then manually insert test data
```

**After (Laravel):**
```bash
php artisan make:migration create_services_table
php artisan migrate
php artisan make:seeder ServiceSeeder
php artisan db:seed
```

**Time Saved:** Version control for databases, easy rollbacks, automated test data generation

---

#### 3. **💎 Eloquent ORM**
**Before (PHP):**
```php
// Manual prepared statements everywhere
$stmt = $pdo->prepare("SELECT * FROM services WHERE category_id = ? AND status = ?");
$stmt->execute([$categoryId, 'active']);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Relationships? Manual joins!
$stmt = $pdo->prepare("SELECT s.*, c.name as category_name 
                       FROM services s 
                       JOIN categories c ON s.category_id = c.id 
                       WHERE s.id = ?");
```

**After (Laravel Eloquent):**
```php
// Simple, readable queries
$services = Service::where('category_id', $categoryId)
                   ->where('status', 'active')
                   ->get();

// Relationships are automatic!
$service = Service::with('category')->find($id);
$categoryName = $service->category->name;
```

**Time Saved:** No SQL writing, automatic relationships, query optimization

---

#### 4. **🏗️ Built-in MVC Architecture**
**Before (PHP):**
```
- booking.php (HTML, PHP logic, SQL queries all mixed)
- admin-services.php (Everything in one file)
- No clear separation of concerns
```

**After (Laravel):**
```
- app/Models/Service.php (Data logic)
- app/Http/Controllers/ServiceController.php (Business logic)
- resources/views/admin/service/index.blade.php (Presentation)
```

**Time Saved:** Clean code structure, easier maintenance, team collaboration ready

---

#### 5. **🔐 Built-in Authentication & Security**
**Before (PHP):**
```php
// Manual session handling, password hashing, middleware
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
// CSRF tokens? Build from scratch
// Password reset? Custom email system
```

**After (Laravel):**
```php
// One line middleware
Route::middleware(['auth'])->group(function () {
    // Protected routes here
});

// Built-in authentication
php artisan make:auth
// CSRF protection automatic
// Password reset included
```

**Time Saved:** Enterprise-level security out of the box

---

#### 6. **📦 Factory & Seeding**
**Before (PHP):**
```php
// Manually create test data in phpMyAdmin
INSERT INTO services (name, price, duration) VALUES
('Service 1', 100, 60),
('Service 2', 150, 90),
...
```

**After (Laravel):**
```php
// Factories create realistic test data
Service::factory(50)->create();

// Need fresh data? One command
php artisan migrate:fresh --seed
```

**Time Saved:** Instant test data, perfect for development

---

### 🎓 Key Lessons Learned

**From 4 Months in PHP to 14 Days in Laravel:**

1. **Frameworks exist for a reason** - They solve common problems so you can focus on business logic
2. **Convention over configuration** - Laravel's opinionated structure speeds up development
3. **Learn fundamentals first** - Understanding pure PHP made Laravel concepts click instantly
4. **Community matters** - Laravel's ecosystem (Laracasts, documentation) is incredible
5. **Modern PHP is beautiful** - Laravel showed me how elegant PHP can be

### 💭 Reflections

Looking back at my 4-month PHP journey, I don't regret a single day. **Building from scratch taught me:**
- How frameworks work under the hood
- Database connection pooling
- Session security
- SQL injection prevention
- The value of good architecture

**But Laravel taught me:**
- How to build applications efficiently
- How to write maintainable code
- How to leverage modern PHP features
- How to think like a professional developer

**The PHP version was my proving ground. The Laravel version is my professional portfolio.**

---

## ✨ Features

### 👥 Customer Portal

- **🔐 User Authentication**
  - Laravel Sanctum authentication
  - Secure registration and login system
  - Password encryption with bcrypt
  - Session management
  - Profile management with image upload
  
- **💆 Service Booking System**
  - Real-time availability checking
  - Interactive calendar interface
  - Multiple service categories (14 categories)
  - Dynamic time slot management
  - Booking confirmation system
  - Payment integration with ToyyibPay

- **📱 User Experience**
  - Responsive design (mobile, tablet, desktop)
  - Modern UI with Bootstrap 5
  - Real-time search functionality
  - Category filtering
  - Service galleries

### 👨‍💼 Admin Panel

- **📊 Dashboard**
  - Real-time statistics with ECharts
  - Revenue tracking and charts
  - Appointment analytics
  - Monthly revenue trends (last 6 months)
  - Daily appointment charts (last 7 days)
  - Top services by booking count
  - Recent appointments overview

- **📅 Appointment Management**
  - View all appointments
  - Appointment status updates
  - Payment status management
  - Customer appointment history
  - Staff assignment

- **💼 Service Management**
  - Full CRUD operations
  - Service catalog management
  - Duration and pricing configuration
  - Category assignment
  - Image upload (up to 3 images per service)

- **🏷️ Service Category & Tag Management**
  - Service category CRUD
  - Service tag CRUD
  - Category-tag relationships
  - Easy organization

- **👥 User Management**
  - Customer accounts management
  - Staff accounts management
  - Admin accounts management
  - Role-based access control (Admin, Staff, Customer)

### 👨‍⚕️ Staff Panel

- **📊 Personalized Dashboard**
  - Staff-specific appointment statistics
  - Personal revenue tracking
  - Today's schedule
  - Weekly appointment trends
  - Top services for that staff member

- **📋 Appointment Management**
  - View assigned appointments
  - Update appointment status
  - Calendar integration
  - Client booking history

- **🔧 Profile Management**
  - Personal information updates
  - Password change
  - Profile image upload

---

## 💻 Technologies & Laravel Features

### Backend

- **Laravel 10.x** - Modern PHP framework with elegant syntax
- **PHP 8.2+** - Modern PHP with improved performance
- **MySQL 8.0** - Relational database management
- **Eloquent ORM** - Database abstraction and relationships
- **Laravel Sanctum** - API token authentication
- **Blade Templating Engine** - Clean, powerful templating
- **Laravel Migrations** - Version control for database schema
- **Database Seeders** - Easy test data generation
- **Model Factories** - Realistic fake data generation
- **Form Request Validation** - Organized validation logic
- **Middleware** - Request filtering and role-based access
- **Artisan Console** - Powerful command-line interface

### Frontend

- **HTML5** - Semantic markup
- **CSS3** - Modern styling with CSS Grid and Flexbox
- **JavaScript (ES6+)** - Modern client-side programming
- **Bootstrap 5** - Responsive UI framework
- **Phoenix Admin Template** - Modern admin dashboard template
- **Apache ECharts 5** - Interactive data visualization
  - Line charts for revenue trends
  - Doughnut charts for appointment status
  - Bar charts for daily appointments
  - Responsive and theme-aware charts

### JavaScript Libraries & Plugins

- **Apache ECharts** - Professional charting library
- **FullCalendar** - Booking calendar (optional integration)
- **SweetAlert2** - Beautiful alert dialogs (if integrated)
- **Font Awesome 6** - Comprehensive icon library

### Third-Party Integration

- **ToyyibPay Payment Gateway** - Secure payment processing
  - Online banking (FPX)
  - Credit/debit card support
  - E-wallet integration

### Development Tools

- **Composer** - PHP dependency manager
- **NPM/Yarn** - Frontend dependency manager
- **Vite** - Modern frontend build tool
- **Git** - Version control

### Laravel Packages Used

- **Laravel Sanctum** - API authentication
- **Laravel Pint** - Code style fixer
- **Spatie Laravel Permission** (optional) - Role and permission management

---

## 📋 System Requirements

- **PHP:** 8.2 or higher
- **MySQL:** 8.0 or higher
- **Composer:** Latest version
- **Node.js:** 18.x or higher (for Vite)
- **NPM/Yarn:** Latest version
- **Apache/Nginx:** Latest stable version
- **Web Server:** XAMPP, Laragon, or similar development stack

---

## 🚀 Installation

### 1️⃣ Clone the Repository

```bash
# Clone the repository
git clone https://github.com/yourusername/lunara-spa-laravel.git
cd lunara-spa-laravel

# Or download and extract the ZIP file
```

### 2️⃣ Install PHP Dependencies

```bash
# Install Composer dependencies
composer install
```

### 3️⃣ Install Frontend Dependencies

```bash
# Install NPM packages
npm install

# Or using Yarn
yarn install
```

### 4️⃣ Setup Environment File

```bash
# Windows Command Prompt
copy .env.example .env

# Windows PowerShell
Copy-Item .env.example .env

# Linux/Mac
cp .env.example .env
```

### 5️⃣ Configure Environment Variables

Edit the `.env` file:

```env
# Application
APP_NAME="Lunara Spa"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spa_laradb
DB_USERNAME=root
DB_PASSWORD=

# ToyyibPay API (update with your credentials)
TOYYIBPAY_SECRET_KEY=your_secret_key_here
TOYYIBPAY_CATEGORY_CODE=your_category_code_here
```

### 6️⃣ Generate Application Key

```bash
php artisan key:generate
```

### 7️⃣ Create Database

Create a MySQL database named `spa_laradb` (or your chosen name):

```sql
CREATE DATABASE spa_laradb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 8️⃣ Run Migrations

```bash
# Run all migrations to create tables
php artisan migrate
```

### 9️⃣ Seed the Database

```bash
# Seed with initial data (users, services, categories, tags)
php artisan db:seed
```

**Default Admin Credentials:**
- Email: `a1@gmail.com`
- Password: `111`

**Default Staff Credentials:**
- Email: `s1@gmail.com`
- Password: `111`

**Default Customer Credentials:**
- Email: `c1@gmail.com`
- Password: `111`

### 🔟 Create Storage Link

```bash
# Create symbolic link for file storage
php artisan storage:link
```

### 1️⃣1️⃣ Compile Assets

```bash
# Development mode with hot reload
npm run dev

# Or build for production
npm run build
```

### 1️⃣2️⃣ Start the Development Server

```bash
# Start Laravel development server
php artisan serve
```

### 1️⃣3️⃣ Access the Application

- **Main Website:** `http://localhost:8000`
- **Admin Panel:** `http://localhost:8000/admin/dashboard`
- **Staff Panel:** `http://localhost:8000/staff/dashboard`

---

## 📁 Project Structure

```
spa/
├── 📂 app/
│   ├── Console/          # Artisan commands
│   ├── Exceptions/       # Exception handling
│   ├── Http/
│   │   ├── Controllers/  # Application controllers
│   │   │   ├── AdminController.php
│   │   │   ├── AppointmentController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ServiceController.php
│   │   │   ├── ServiceCategoryController.php
│   │   │   ├── ServiceTagController.php
│   │   │   └── ...
│   │   ├── Middleware/   # Custom middleware
│   │   └── Kernel.php
│   ├── Models/           # Eloquent models
│   │   ├── User.php
│   │   ├── Appointment.php
│   │   ├── Service.php
│   │   ├── ServiceCategory.php
│   │   ├── ServiceTag.php
│   │   └── ...
│   ├── Providers/        # Service providers
│   └── Services/         # Business logic services
│       ├── ToyyibPayService.php
│       └── ImgBBService.php
├── 📂 bootstrap/         # Framework bootstrap
├── 📂 config/            # Configuration files
│   ├── app.php
│   ├── database.php
│   ├── sanctum.php
│   └── services.php
├── 📂 database/
│   ├── factories/        # Model factories
│   ├── migrations/       # Database migrations
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   ├── 2024_09_22_165816_create_service_categories_table.php
│   │   ├── 2024_09_22_165906_create_service_tags_table.php
│   │   ├── 2024_09_22_173017_create_services_table.php
│   │   ├── 2024_09_25_155610_create_appointments_table.php
│   │   └── ...
│   └── seeders/          # Database seeders
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       ├── ServiceSeeder.php
│       └── ServiceCategoryTagSeeder.php
├── 📂 public/            # Public assets
│   ├── assets/           # Theme assets
│   ├── storage/          # Symlink to storage
│   └── index.php         # Entry point
├── 📂 resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   ├── views/            # Blade templates
│   │   ├── admin/        # Admin panel views
│   │   │   ├── index.blade.php (Dashboard)
│   │   │   ├── service/
│   │   │   ├── service-category/
│   │   │   ├── service-tag/
│   │   │   ├── administrator/
│   │   │   └── staff/
│   │   ├── components/   # Reusable components
│   │   │   ├── admin/
│   │   │   │   ├── layout.blade.php
│   │   │   │   ├── sidebar.blade.php
│   │   │   │   └── navbar.blade.php
│   │   │   └── public/
│   │   ├── public/       # Public-facing views
│   │   └── layouts/      # Layout templates
│   └── lang/             # Translations
├── 📂 routes/
│   ├── web.php           # Web routes
│   ├── api.php           # API routes
│   └── channels.php      # Broadcast channels
├── 📂 storage/           # Application storage
│   ├── app/
│   │   └── public/       # User uploads
│   ├── framework/
│   └── logs/
├── 📂 tests/             # Automated tests
├── .env                  # Environment variables
├── .env.example          # Environment template
├── artisan               # Artisan CLI
├── composer.json         # PHP dependencies
├── package.json          # Node dependencies
├── phpunit.xml           # PHPUnit configuration
├── vite.config.js        # Vite configuration
└── README.md             # This file
```

---

## 🖼️ Image Assets & Customization

This project includes Lunara Spa-specific branding and placeholder images. If you're using this as a template for your own spa business, you'll need to replace these images with your own branding materials.

### Lunara Spa Specific Images

These images are specific to Lunara Spa branding and should be replaced with your own:

#### **1. Logo Files** (`public/assets/img/KSB/`)
- `big-logo.png` - Main logo (used in navbar, footer, login pages)
- `small-logo.png` - Smaller version of logo for compact displays

#### **2. Service Category Images** (`public/assets/img/KSB/`)
- `sc2.png` - Service category image (body massage)
- Other service images may be stored here

#### **3. Hero/Background Images** (`public/assets/img/KSB/`)
- `home1.jpg` - Hero/background image (used in authentication layout pages)

#### **4. Favicon** (`public/assets/img/favicons/`)
- `faviconKSB.png` - Custom favicon for Lunara Spa (used across all pages)

### Generic Slider Images

The homepage uses these **generic slider images** that are **NOT Lunara-specific**. These are placeholder images and should be replaced with your own professional spa images:

#### **Homepage Slider** (`public/assets/img/slider/`)
- `11.png` - Slider image 1
- `10.png` - Slider image 2
- `9.png` - Slider image 3

> **⚠️ IMPORTANT:** If you're deploying this for your own spa business, please replace all slider images with your own high-quality images that represent your brand and services.

### How to Replace Images

1. **Logo & Favicon:**
   - Replace `public/assets/img/KSB/big-logo.png` with your main logo (recommended: PNG with transparent background)
   - Replace `public/assets/img/KSB/small-logo.png` with your compact logo
   - Replace `public/assets/img/favicons/faviconKSB.png` with your favicon (32x32 or 16x16 PNG)

2. **Hero Images:**
   - Replace `public/assets/img/KSB/home1.jpg` with your spa's hero image
   - Recommended dimensions: 1920x1080 or similar high-resolution format

3. **Slider Images:**
   - Replace slider images in `public/assets/img/slider/` with your own images
   - Maintain similar dimensions for consistent display
   - Use high-quality images that showcase your spa's ambiance and services

4. **Service Category Images:**
   - Update service category images to match your actual services
   - Use professional photography or licensed stock images

### Image Sources Attribution

The current placeholder images in this project are sourced from:
- **Freepik** (https://www.freepik.com) - Free images under Freepik License
- **Unsplash** (https://unsplash.com) - Free images under Unsplash License  
- **Pexels** (https://www.pexels.com) - Free images under Pexels License

**Lunara Spa Logo & Brand Identity** were created by **Muhammad Ilyas Bin Amran** as original work.

---

## 🗄️ Database Schema

### Main Tables

- **users** - Customer, staff, and admin accounts (polymorphic)
- **appointments** - Service bookings and appointments
- **services** - Spa services catalog
- **service_categories** - Service category organization
- **service_tags** - Service tags for filtering
- **service_category_tags** - Pivot table for category-tag relationships
- **banks** - Bank information for staff payments
- **referrals** - Referral system tracking

### Key Relationships

```php
// User Model
public function appointments() // User has many appointments as customer
public function staffAppointments() // User has many appointments as staff

// Service Model
public function category() // Service belongs to category
public function appointments() // Service has many appointments

// ServiceCategory Model
public function services() // Category has many services
public function tags() // Category has many tags (many-to-many)

// Appointment Model
public function user() // Appointment belongs to user (customer)
public function staff() // Appointment belongs to user (staff)
public function service() // Appointment belongs to service
```

---


## 🔒 Security Features

### Laravel Built-in Security

1. **CSRF Protection**
   - Automatic CSRF token generation
   - Token validation on all POST/PUT/PATCH/DELETE requests

2. **SQL Injection Prevention**
   - Eloquent ORM with parameterized queries
   - Query Builder with parameter binding

3. **XSS Protection**
   - Blade automatic escaping: `{{ $variable }}`
   - Raw output when needed: `{!! $html !!}`

4. **Authentication**
   - Laravel Sanctum for secure authentication
   - Password hashing with bcrypt
   - Session management

5. **Environment Variables**
   - Sensitive data in `.env` file
   - `.env` excluded from version control

6. **Mass Assignment Protection**
   - `$fillable` or `$guarded` properties in models

---

## 📊 Dashboard Analytics

The admin and staff dashboards feature comprehensive analytics powered by Apache ECharts:

### Admin Dashboard
- **Total Appointments**: Overall appointment statistics
- **Revenue Tracking**: Total revenue from paid appointments
- **Today's Appointments**: Real-time today's bookings
- **Customer Count**: Total registered customers
- **Monthly Revenue Chart**: 6-month revenue trend (line chart)
- **Appointment Status**: Distribution by status (doughnut chart)
- **Daily Appointments**: Last 7 days activity (bar chart)
- **Top Services**: Most booked services with revenue
- **Recent Appointments**: Latest 10 bookings

### Staff Dashboard
All metrics filtered for the specific staff member:
- Personal appointment statistics
- Personal revenue tracking
- Assigned appointments
- Top services performed
- Personal weekly trends

---

## 🤝 Contributing

This project was built as a solo learning project, but contributions are welcome!

### How to Contribute

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Development Guidelines

- Follow Laravel best practices
- Write meaningful commit messages
- Add comments for complex logic
- Update documentation as needed
- Test your changes thoroughly

---

## 🐛 Bug Reports

Found a bug? Please open an issue with:
- Description of the bug
- Steps to reproduce
- Expected behavior
- Actual behavior
- Screenshots (if applicable)
- Environment details (PHP version, Laravel version, OS)

---

## 📜 License & Disclaimer

### Educational Use License

This project is developed for **educational and learning purposes only** as a personal learning project.

**Code License:** The source code is available under the MIT License for educational reference.

### ⚠️ Important Copyright Notice

**Brand & Assets Attribution:**
- **Inspiration:** This project was inspired by Kapas Spa Beauty's business model
- **Logo & Brand:** The Lunara Spa logo and brand identity were **created by Muhammad Ilyas Bin Amran** as original work
- **Service Images:** All service category images are sourced from:
  - **Freepik** (https://www.freepik.com) - Free images under Freepik License
  - **Unsplash** (https://unsplash.com) - Free images under Unsplash License
  - **Pexels** (https://www.pexels.com) - Free images under Pexels License
- **ToyyibPay:** The ToyyibPay brand and API belong to ToyyibPay Sdn Bhd
- This project uses these materials **strictly for educational demonstration purposes**

### Usage Restrictions

- ✅ **Allowed:** Use the code for learning, study, and portfolio purposes
- ✅ **Allowed:** Reference the architecture and implementation patterns
- ✅ **Allowed:** Fork and modify for personal educational projects
- ✅ **Allowed:** Use of images from Freepik, Unsplash, and Pexels per their respective licenses
- ❌ **NOT Allowed:** Commercial use without proper licensing
- ❌ **NOT Allowed:** Use of Lunara Spa brand and logo without permission from creator
- ❌ **NOT Allowed:** Violating Freepik, Unsplash, or Pexels license terms

### Fair Use Statement

This project is created as a **portfolio demonstration** and **educational case study** to showcase:
- Laravel framework proficiency
- Full-stack web development skills
- Modern PHP development practices
- System architecture design
- Problem-solving abilities

**If you are the copyright holder** of any assets used in this project and would like them removed, please contact me immediately.

---

### MIT License (Code Only)

```
MIT License

Copyright (c) 2024 Muhammad Ilyas Bin Amran

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

**Note:** This license applies to the source code only. Third-party libraries, logos, images, and brand materials retain their original licenses and copyrights.

---

## 👤 Author

**Muhammad Ilyas Bin Amran**

- 📧 Email: muhammadilyasamran@gmail.com
- 💻 GitHub: [@unatesta175](https://github.com/unatesta175)
- 🔗 LinkedIn: [MUHAMMAD ILYAS BIN AMRAN](https://linkedin.com/in/muhammad-ilyas-bin-amran-3a9a2a298)

---

## 🙏 Acknowledgments

### Special Thanks

- **Picrust IT Technologies** - For the internship opportunity and mentorship
- **My Mentor at Picrust** - For introducing me to Laravel and pushing me to learn frameworks
- **Jeffrey Way & Laracasts** - For the incredible [Laravel 8 From Scratch](https://laracasts.com/series/laravel-8-from-scratch) course that transformed my development approach
- **Laravel Community** - For excellent documentation and community support
- **Taylor Otwell** - For creating Laravel
- **Stack Overflow** - For debugging assistance
- **All open-source contributors** - For the amazing packages and tools

---

## 📞 Support

Need help? Have questions?

- 📧 Email: muhammadilyasamran@gmail.com
- 💬 Issues: [GitHub Issues](https://github.com/yourusername/lunara-spa-laravel/issues)
- 📖 Laravel Docs: [Laravel Documentation](https://laravel.com/docs)
- 🎓 Laracasts: [Laravel Learning Platform](https://laracasts.com)

---

## 🎓 Learning Resources

If you want to learn Laravel like I did, I highly recommend:

- 📚 **[Laravel 8 From Scratch - Laracasts](https://laracasts.com/series/laravel-8-from-scratch)** - The course that taught me Laravel (70 episodes)
- 📖 **[Laravel Documentation](https://laravel.com/docs)** - Comprehensive official documentation
- 🎥 **[Laracasts](https://laracasts.com)** - Premium Laravel screencasts
- 📚 **[Laravel News](https://laravel-news.com)** - Stay updated with Laravel ecosystem
- 💻 **[Laravel Daily](https://laraveldaily.com)** - Daily Laravel tips and tutorials

---

## 💰 Hire Me

Looking for a Laravel developer who learns fast and builds efficiently?

I've proven I can:
- ✅ Master new frameworks quickly (Laravel in 12 days)
- ✅ Build full-featured applications from scratch (14-day transformation)
- ✅ Understand both fundamentals and modern practices
- ✅ Write clean, maintainable Laravel code
- ✅ Implement complex features (booking systems, analytics, payment integration)
- ✅ Work independently and deliver complete projects

**Available for:**
- Laravel development projects
- Full-stack web development
- API development
- Code review and consultation
- Freelance work
- Full-time opportunities

**Skills:**
- Laravel 10.x
- PHP 8.2+
- MySQL
- Eloquent ORM
- Blade Templating
- RESTful APIs
- Git
- JavaScript/jQuery
- Bootstrap
- Payment Gateway Integration

Contact: muhammadilyasamran@gmail.com

---

<div align="center">

### ⭐ If you found this project helpful or interesting, please consider giving it a star!

**Built with ⚡ and Laravel by Muhammad Ilyas Bin Amran**

*From 4 months of PHP struggle to 14 days of Laravel elegance*

*"Laravel taught me that knowing when to use a framework is just as important as knowing how to build without one."*

---

![Made with Laravel](https://img.shields.io/badge/Made%20with-Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Made with Love](https://img.shields.io/badge/Made%20with-Love-red?style=for-the-badge&logo=heart&logoColor=white)
![Powered by Laracasts](https://img.shields.io/badge/Learned%20from-Laracasts-3F5364?style=for-the-badge&logo=laravel&logoColor=white)
![Educational Purpose](https://img.shields.io/badge/Educational-Purpose%20Only-orange?style=for-the-badge&logo=graduation-cap&logoColor=white)

**© 2024 Muhammad Ilyas Bin Amran**

*Educational Portfolio Project • Built in September 2024 • Laravel Transformation in 14 Days • Learned from [Laracasts](https://laracasts.com/series/laravel-8-from-scratch) • For Learning Purposes Only*

---

</div>



