<div align="center">

# Mehran - Workshop Management System
# مدیریان تعمیرگاه مهران

[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.1+-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

A comprehensive multi-tenant workshop management platform for automotive repair shops with customer portal, appointment scheduling, repair tracking, invoicing, and REST API.

پلتفرم جامع مدیریت تعمیرگاه خودرو با پورتال مشتری، نوبت‌دهی، پیگیری تعمیرات، صدور فاکتور و API REST

---

[![Tests](https://github.com/your-repo/mehran/actions/workflows/tests.yml/badge.svg)](https://github.com/your-repo/mehran/actions/workflows/tests.yml)
[![PHP Version](https://img.shields.io/packagist/php-v/laravel/laravel)](https://php.net)

</div>

---

## 📋 Table of Contents / فهرست مطالب

- [Features / امکانات](#-features--امکانات)
- [Screenshots / تصاویر](#-screenshots--تصاویر)
- [Tech Stack / فناوری‌ها](#-tech-stack--فناوری‌ها)
- [Architecture / معماری](#-architecture--معماری)
- [Project Structure / ساختار پروژه](#-project-structure--ساختار-پروژه)
- [Installation / نصب و راه‌اندازی](#-installation--نصب-و-راهاندازی)
- [Configuration / پیکربندی](#-configuration--پیکربندی)
- [Database / پایگاه داده](#-database--پایگاه-داده)
- [Running / اجرا](#-running--اجرا)
- [Docker / داکر](#-docker--داکر)
- [API Documentation / مستندات API](#-api-documentation--مستندات-api)
- [Testing / تست](#-testing--تست)
- [Deployment / استقرار](#-deployment--استقرار)
- [Roadmap / نقشه راه](#-roadmap--نقشه-راه)
- [Contributing / مشارکت](#-contributing--مشارکت)
- [License / مجوز](#-license--مجوز)

---

## 🚀 Features / امکانات

### 👑 Super Admin / مدیر کل
- Dashboard with platform-wide analytics / داشبورد با تحلیل‌های سراسری
- Workshop management (view, toggle active/inactive) / مدیریت تعمیرگاه‌ها
- User management (CRUD) / مدیریت کاربران
- Subscription plan management / مدیریت اشتراک‌ها
- Platform reports and revenue tracking / گزارش‌ها و پیگیری درآمد

### 🔧 Mechanic Owner / مالک تعمیرگاه
- Workshop dashboard with daily/monthly stats / داشبورد با آمار روزانه و ماهانه
- Customer management / مدیریت مشتریان
- Vehicle registration and tracking / ثبت و پیگیری خودروها
- Appointment scheduling & confirmation / نوبت‌دهی و تأیید نوبت‌ها
- Repair workflow (waiting → in_repair → ready → delivered) / فرآیند تعمیر
- Service & parts catalog management / مدیریت خدمات و قطعات
- Invoice generation with PDF export / صدور فاکتور با خروجی PDF
- Payment tracking (cash, card, online) / پیگیری پرداخت‌ها
- SMS logging and messaging / لاگ و ارسال پیامک
- Reports and analytics / گزارش‌ها و تحلیل‌ها

### 👤 Customer / مشتری
- Customer portal dashboard / پورتال مشتری
- Vehicle list with health score / لیست خودروها با امتیاز سلامت
- Appointment booking and cancellation / رزرو و لغو نوبت
- Repair history and details / تاریخچه و جزئیات تعمیرات
- Invoice viewing and PDF download / مشاهده و دانلود فاکتور
- Service reminders / یادآوری سرویس‌ها
- Emergency roadside assistance requests / درخواست امداد جاده‌ای
- Review and rating system / سیستم نظردهی و امتیازدهی
- Profile management / مدیریت پروفایل

### 🔑 Authentication & Authorization / احراز هویت و مجوزها
- Multi-role system (Super Admin, Owner, Employee, Customer) / سیستم چند نقشی
- Laravel Sanctum API tokens / توکن‌های API با Sanctum
- Role-based access control (Spatie Permission) / کنترل دسترسی مبتنی بر نقش
- Workshop-scoped data isolation / جداسازی داده‌ها بر اساس تعمیرگاه

### 🎯 Additional Features / امکانات جانبی
- Vehicle health scoring algorithm / الگوریتم امتیاز سلامت خودرو
- Service reminders (oil, filter, brake, timing belt, insurance, inspection) / یادآوری سرویس‌ها
- Loyalty points system / سیستم امتیاز وفاداری
- Discount codes (percentage & fixed) / کدهای تخفیف
- RTL (Right-to-Left) Persian interface / رابط کاربری فارسی RTL
- PDF invoice generation / تولید فاکتور PDF

---

## 📸 Screenshots / تصاویر

> Screenshots will be added after UI polish phase.
> تصاویر پس از مرحله نهایی رابط کاربری اضافه خواهند شد.

| Mechanic Dashboard | Customer Portal | Invoice PDF |
|:---:|:---:|:---:|
| *Coming soon* | *Coming soon* | *Coming soon* |

---

## 🎬 Demo / نمایش

> A live demo will be available at: `http://localhost:8080` (after Docker setup)
>
> نمایش زنده در آدرس زیر در دسترس خواهد بود

---

## 🛠 Tech Stack / فناوری‌ها

### Backend / بک‌اند
| Technology | Version | Purpose / کاربرد |
|---|---|---|
| [Laravel](https://laravel.com) | 12.x | PHP Framework / فریمورک PHP |
| [PHP](https://php.net) | 8.2+ | Runtime / محیط اجرا |
| [MySQL](https://mysql.com) | 8.0 | Primary Database / پایگاه داده اصلی |
| [Redis](https://redis.io) | Alpine | Cache & Queue / کش و صف |
| [Sanctum](https://laravel.com/docs/sanctum) | 4.x | API Authentication / احراز هویت API |
| [Spatie Permission](https://spatie.be/docs/laravel-permission) | 6.x | Role & Permission Management / مدیریت نقش و مجوز |
| [DomPDF](https://github.com/barryvdh/laravel-dompdf) | 3.x | PDF Generation / تولید PDF |
| [Laravel Breeze](https://laravel.com/docs/starter-kits) | 2.x | Authentication Scaffolding / اسکافلد احراز هویت |

### Frontend / فرانت‌اند
| Technology | Version | Purpose / کاربرد |
|---|---|---|
| [Tailwind CSS](https://tailwindcss.com) | 3.x | Utility-First CSS / CSS ابزارمحور |
| [Alpine.js](https://alpinejs.dev) | 3.x | Lightweight Interactivity / تعامل سبک |
| [Vite](https://vitejs.dev) | 7.x | Build Tool / ابزار ساخت |
| [Axios](https://axios-http.com) | 1.x | HTTP Client / کلاینت HTTP |

### DevOps / عملیات
| Technology | Purpose / کاربرد |
|---|---|
| [Docker](https://docker.com) | Containerization / کانتینرسازی |
| [Nginx](https://nginx.org) | Web Server / سرور وب |
| [GitHub Actions](https://github.com/features/actions) | CI/CD Pipeline / خط لوله CI/CD |

---

## 🏗 Architecture / معماری

### System Overview / نمای کلی سیستم

```mermaid
graph TB
    subgraph "Client Layer / لایه کلاینت"
        A[Web Browser]
        B[Mobile App - API]
    end

    subgraph "Application Layer / لایه اپلیکیشن"
        C[Nginx / Web Server]
        D[Laravel Application]
        E[Queue Worker]
        F[Scheduler]
    end

    subgraph "Data Layer / لایه داده"
        G[(MySQL 8.0)]
        H[(Redis)]
    end

    A --> C
    B -->|API v1| C
    C --> D
    D --> G
    D --> H
    E --> D
    F --> D
```

### Role-Based Architecture / معماری مبتنی بر نقش

```mermaid
graph LR
    subgraph "Roles / نقش‌ها"
        SA[Super Admin]
        MO[Mechanic Owner]
        ME[Employee]
        CU[Customer]
    end

    subgraph "Modules / ماژول‌ها"
        W[Workshop Management]
        C[Customer Management]
        V[Vehicle Management]
        A[Appointment Scheduling]
        R[Repair Tracking]
        I[Invoice & Payment]
        S[Service & Parts]
        SMS[SMS Messaging]
        ER[Emergency Requests]
        RP[Reports]
    end

    SA --> W
    SA --> RP
    MO --> C
    MO --> V
    MO --> A
    MO --> R
    MO --> I
    MO --> S
    MO --> SMS
    MO --> RP
    ME --> R
    ME --> V
    CU --> V
    CU --> A
    CU --> ER
```

### Database Schema / نمودار پایگاه داده

```mermaid
erDiagram
    USER ||--o{ WORKSHOP_USER : "belongs to"
    WORKSHOP ||--o{ WORKSHOP_USER : "has"
    WORKSHOP ||--o{ CUSTOMER : "has"
    WORKSHOP ||--o{ VEHICLE : "has"
    WORKSHOP ||--o{ SERVICE_CATEGORY : "has"
    WORKSHOP ||--o{ SERVICE : "has"
    WORKSHOP ||--o{ PART : "has"
    CUSTOMER ||--o{ VEHICLE : "owns"
    CUSTOMER ||--o{ APPOINTMENT : "books"
    CUSTOMER ||--o{ REPAIR : "requests"
    CUSTOMER ||--o{ INVOICE : "receives"
    VEHICLE ||--o{ APPOINTMENT : "for"
    VEHICLE ||--o{ REPAIR : "under"
    VEHICLE ||--o{ SERVICE_REMINDER : "tracked by"
    APPOINTMENT ||--o| REPAIR : "converts to"
    REPAIR ||--o| INVOICE : "generates"
    REPAIR }o--o{ SERVICE : "includes"
    REPAIR }o--o{ PART : "uses"
    INVOICE ||--o{ PAYMENT : "paid via"
    REPAIR ||--o| REVIEW : "rated by"
    WORKSHOP ||--o{ DISCOUNT_CODE : "offers"
    WORKSHOP ||--o{ SMS_LOG : "sends"
    WORKSHOP ||--o{ EMERGENCY_REQUEST : "receives"
    CUSTOMER ||--o{ LOYALTY_TRANSACTION : "earns"
```

---

## 📁 Project Structure / ساختار پروژه

```
mehran/
├── app/
│   ├── Actions/                    # Business logic actions
│   ├── DTOs/                       # Data Transfer Objects
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/V1/             # REST API Controllers
│   │   │   ├── Auth/               # Authentication Controllers
│   │   │   ├── Customer/           # Customer Portal Controllers
│   │   │   ├── Mechanic/           # Workshop Owner Controllers
│   │   │   └── SuperAdmin/         # Platform Admin Controllers
│   │   ├── Middleware/             # Custom Middleware
│   │   ├── Requests/               # Form Request Validation
│   │   └── Resources/              # API Resources
│   ├── Models/                     # Eloquent Models
│   ├── Notifications/              # Notification Classes
│   ├── Observers/                  # Model Observers
│   ├── Policies/                   # Authorization Policies
│   ├── Providers/                  # Service Providers
│   ├── Repositories/               # Repository Pattern
│   ├── Services/                   # Service Classes
│   └── View/                       # View Components
├── bootstrap/                      # Application Bootstrap
├── config/                         # Configuration Files
├── database/
│   ├── factories/                  # Model Factories
│   ├── migrations/                 # Database Migrations
│   └── seeders/                    # Database Seeders
├── docker/
│   ├── nginx/                      # Nginx Configuration
│   └── php/                        # PHP Dockerfile
├── public/                         # Public Assets
├── resources/
│   ├── css/                        # Stylesheets
│   ├── js/                         # JavaScript
│   └── views/
│       ├── auth/                   # Authentication Views
│       ├── customer/               # Customer Portal Views
│       ├── layouts/                # Layout Templates
│       ├── mechanic/               # Mechanic Dashboard Views
│       ├── pdfs/                   # PDF Templates
│       └── super-admin/            # Admin Panel Views
├── routes/
│   ├── api.php                     # API Routes
│   ├── auth.php                    # Auth Routes
│   ├── console.php                 # Console Routes
│   └── web.php                     # Web Routes
├── storage/                        # Application Storage
├── tests/
│   ├── Feature/                    # Feature Tests
│   └── Unit/                       # Unit Tests
├── .env.example                    # Environment Template
├── docker-compose.yml              # Docker Compose Config
├── phpunit.xml                     # PHPUnit Config
└── vite.config.js                  # Vite Configuration
```

---

## 📦 Installation / نصب و راه‌اندازی

### Prerequisites / پیش‌نیازها

- PHP 8.2 or higher
- Composer 2.x
- Node.js 18+ & npm
- MySQL 8.0 or SQLite
- Redis (optional, for production)

### Quick Setup / راه‌اندازی سریع

```bash
# Clone the repository / کلون مخزن
git clone https://github.com/your-repo/mehran.git
cd mehran

# Install dependencies / نصب وابستگی‌ها
composer setup

# Or run manually / یا دستی اجرا کنید
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
npm install
npm run build
```

### Manual Setup / نصب دستی

```bash
# 1. Install PHP dependencies
composer install

# 2. Create environment file
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Configure database in .env (see Configuration section)

# 5. Run migrations
php artisan migrate --force

# 6. Seed database (optional)
php artisan db:seed

# 7. Install frontend dependencies
npm install

# 8. Build assets
npm run build
```

---

## ⚙️ Configuration / پیکربندی

### Environment Variables / متغیرهای محیطی

Copy `.env.example` to `.env` and configure:

```env
# Application / اپلیکیشن
APP_NAME="Mehran Workshop"
APP_ENV=local
APP_KEY=your-generated-key
APP_DEBUG=true
APP_URL=http://localhost:8080

APP_LOCALE=fa
APP_FALLBACK_LOCALE=en

# Database / پایگاه داده
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=mehran
DB_USERNAME=root
DB_PASSWORD=root

# Session / نشست
SESSION_DRIVER=database
SESSION_LIFETIME=120

# Cache / کش
CACHE_STORE=redis

# Queue / صف
QUEUE_CONNECTION=redis

# Redis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail / ایمیل
MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
```

---

## 🗄 Database Setup / راه‌اندازی پایگاه داده

### Default Database: SQLite / پایگاه داده پیش‌فرض: SQLite

The application uses SQLite by default for development. No additional setup needed.

### MySQL (Production) / MySQL (تولید)

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mehran
DB_USERNAME=root
DB_PASSWORD=
```

### Database Tables / جداول پایگاه داده

| Table | Description / توضیحات |
|---|---|
| `users` | System users / کاربران سیستم |
| `workshops` | Workshop information / اطلاعات تعمیرگاه |
| `workshop_user` | Workshop-User pivot / جدول واسط تعمیرگاه-کاربر |
| `customers` | Workshop customers / مشتریان تعمیرگاه |
| `vehicles` | Customer vehicles / خودروهای مشتری |
| `service_categories` | Service categories / دسته‌بندی خدمات |
| `services` | Available services / خدمات موجود |
| `parts` | Parts inventory / انبار قطعات |
| `appointments` | Customer appointments / نوبت‌های مشتری |
| `repairs` | Repair records / رکوردهای تعمیر |
| `repair_services` | Repair-Service pivot / خدمات تعمیر |
| `repair_parts` | Repair-Part pivot / قطعات تعمیر |
| `invoices` | Generated invoices / فاکتورهای صادره |
| `payments` | Payment records / رکوردهای پرداخت |
| `reviews` | Customer reviews / نظرات مشتریان |
| `sms_logs` | SMS history / تاریخچه پیامک |
| `service_reminders` | Vehicle service reminders / یادآوری سرویس خودرو |
| `emergency_requests` | Emergency assistance / درخواست‌های امداد |
| `loyalty_transactions` | Loyalty points / تراکنش‌های وفاداری |
| `discount_codes` | Discount codes / کدهای تخفیف |
| `plans` | Subscription plans / طرح‌های اشتراک |
| `workshop_subscriptions` | Active subscriptions / اشتراک‌های فعال |
| `personal_access_tokens` | Sanctum API tokens / توکن‌های API |

---

## ▶️ Running the Application / اجرای اپلیکیشن

### Development / توسعه

```bash
# Run all services concurrently / اجرای همزمان همه سرویس‌ها
composer dev
```

This starts:
- Laravel development server (`http://localhost:8000`)
- Queue worker
- Log viewer (Pail)
- Vite dev server

### Individual Commands / دستورات جداگانه

```bash
# Start PHP development server
php artisan serve

# Start Vite dev server
npm run dev

# Start queue worker
php artisan queue:work

# Start log viewer
php artisan pail
```

### Production Build / ساخت تولید

```bash
# Build frontend assets
npm run build

# Optimize application
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🐳 Docker Setup / راه‌اندازی داکر

### Services / سرویس‌ها

| Service | Container | Port | Description |
|---|---|---|---|
| **app** | mehran-app | 9000 | PHP-FPM Application |
| **nginx** | mehran-nginx | 8080 | Web Server |
| **mysql** | mehran-mysql | 3307 | Database |
| **redis** | mehran-redis | 6380 | Cache/Queue |
| **queue** | mehran-queue | - | Queue Worker |
| **scheduler** | mehran-scheduler | - | Task Scheduler |

### Quick Start / شروع سریع

```bash
# Build and start all services
docker-compose up -d --build

# Run migrations
docker exec mehran-app php artisan migrate --force

# Seed database (optional)
docker exec mehran-app php artisan db:seed

# Access the application
# وب: http://localhost:8080
```

### Useful Commands / دستورات مفید

```bash
# View logs
docker-compose logs -f

# Stop all services
docker-compose down

# Stop and remove volumes
docker-compose down -v

# Execute artisan command
docker exec mehran-app php artisan <command>

# Access PHP container shell
docker exec -it mehran-app bash
```

---

## 📡 API Documentation / مستندات API

### Base URL / آدرس پایه

```
http://localhost:8080/api/v1
```

### Authentication / احراز هویت

The API uses **Laravel Sanctum** token-based authentication.

```
Authorization: Bearer {your-token}
```

### Endpoints / نقاط اتصال

#### Public Routes / مسیرهای عمومی

| Method | Endpoint | Description | Body |
|---|---|---|---|
| `POST` | `/api/v1/login` | Login / ورود | `email`, `password` |
| `POST` | `/api/v1/register` | Register / ثبت‌نام | `name`, `email`, `phone`, `password`, `password_confirmation` |

#### Protected Routes / مسیرهای محافظت‌شده

| Method | Endpoint | Description |
|---|---|---|
| `POST` | `/api/v1/logout` | Logout / خروج |
| `GET` | `/api/v1/user` | Get authenticated user / دریافت کاربر |
| `GET` | `/api/v1/my-vehicles` | List user's vehicles / لیست خودروهای کاربر |
| `GET` | `/api/v1/vehicles` | List all vehicles / لیست همه خودروها |
| `GET` | `/api/v1/vehicles/{id}` | Vehicle details / جزئیات خودرو |
| `GET` | `/api/v1/appointments` | List appointments / لیست نوبت‌ها |
| `POST` | `/api/v1/appointments` | Book appointment / رزرو نوبت |
| `PATCH` | `/api/v1/appointments/{id}/cancel` | Cancel appointment / لغو نوبت |
| `GET` | `/api/v1/my-repairs` | List user's repairs / لیست تعمیرات کاربر |
| `GET` | `/api/v1/repairs` | List all repairs / لیست همه تعمیرات |
| `GET` | `/api/v1/repairs/{id}` | Repair details / جزئیات تعمیر |
| `GET` | `/api/v1/my-invoices` | List user's invoices / لیست فاکتورهای کاربر |
| `GET` | `/api/v1/invoices` | List all invoices / لیست همه فاکتورها |
| `GET` | `/api/v1/invoices/{id}` | Invoice details / جزئیات فاکتور |

### Example Requests / نمونه درخواست‌ها

**Login / ورود**

```bash
curl -X POST http://localhost:8080/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{"email": "user@example.com", "password": "password"}'
```

**Response / پاسخ**

```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com",
    "phone": "09123456789"
  },
  "token": "1|abc123..."
}
```

---

## 🧪 Testing / تست

### Run All Tests / اجرای همه تست‌ها

```bash
composer test
# or
php artisan test
```

### Test Structure / ساختار تست‌ها

```
tests/
├── Feature/
│   ├── Api/
│   │   └── AuthTest.php              # API Authentication Tests
│   ├── Auth/
│   │   ├── AuthenticationTest.php     # Login Flow Tests
│   │   ├── EmailVerificationTest.php  # Email Verification Tests
│   │   ├── PasswordConfirmationTest.php
│   │   ├── PasswordResetTest.php
│   │   ├── PasswordUpdateTest.php
│   │   └── RegistrationTest.php       # Registration Tests
│   ├── Customer/
│   │   └── DashboardTest.php          # Customer Dashboard Tests
│   ├── Mechanic/
│   │   └── DashboardTest.php          # Mechanic Dashboard Tests
│   ├── ProfileTest.php                # Profile Management Tests
│   └── ExampleTest.php
├── Unit/
│   └── ExampleTest.php
└── TestCase.php
```

### Test Coverage Areas / حوزه‌های پوشش تست

- Authentication flows (login, register, logout, password reset)
- API endpoint responses and status codes
- Role-based access control
- Customer dashboard functionality
- Mechanic dashboard functionality
- Profile management

---

## 🚀 Deployment / استقرار

### Environment Setup / راه‌اندازی محیط

```bash
# Production optimizations
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Build frontend assets
npm ci && npm run build

# Run migrations
php artisan migrate --force
```

### Recommended Production Stack / استک تولید پیشنهادی

- **Web Server**: Nginx with PHP-FPM
- **Database**: MySQL 8.0
- **Cache/Queue**: Redis
- **Process Manager**: Supervisor (for queue workers)
- **SSL**: Let's Encrypt

### Queue Worker (Production) / کارگر صف (تولید)

```bash
# Start queue worker with Supervisor
php artisan queue:work --sleep=3 --tries=3 --max-time=3600
```

### Scheduler (Production) / زمانبند (تولید)

```bash
# Add to crontab
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 1>&1
```

---

## 🗺 Roadmap / نقشه راه

### Completed / تکمیل شده
- [x] Multi-role authentication system
- [x] Workshop management (Super Admin)
- [x] Customer management (Mechanic)
- [x] Vehicle management with health scoring
- [x] Appointment scheduling system
- [x] Repair workflow tracking
- [x] Invoice generation with PDF export
- [x] Parts inventory management
- [x] Service catalog management
- [x] SMS logging
- [x] Emergency roadside assistance
- [x] Service reminders
- [x] Customer reviews and ratings
- [x] Loyalty points system
- [x] Discount codes
- [x] REST API with Sanctum
- [x] Docker setup
- [x] CI/CD with GitHub Actions

### Planned / برنامه‌ریزی شده
- [ ] Real-time notifications (WebSocket)
- [ ] Mobile app (Flutter/React Native)
- [ ] Multi-language support (English interface)
- [ ] Advanced analytics dashboard with charts
- [ ] Automated service reminder notifications (SMS/Email)
- [ ] Online payment gateway integration
- [ ] Vehicle photo upload and gallery
- [ ] Workshop subscription management improvements
- [ ] Barcode/QR code scanning for parts
- [ ] Export reports to Excel/CSV

---

## 🤝 Contributing / مشارکت

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Guidelines / راهنمای توسعه

- Follow PSR-12 coding standards
- Write tests for new features
- Update documentation as needed
- Use meaningful commit messages

---

## 📄 License / مجوز

This project is licensed under the **MIT License**.

```
MIT License

Copyright (c) 2026 Mehran Workshop Management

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

---

## 🙏 Acknowledgements / قدردانی

- [Laravel](https://laravel.com) - The PHP Framework for Web Artisans
- [Tailwind CSS](https://tailwindcss.com) - Utility-First CSS Framework
- [Alpine.js](https://alpinejs.dev) - Lightweight JavaScript Framework
- [Spatie](https://spatie.be) - Laravel Permission Package
- [DomPDF](https://github.com/barryvdh/laravel-dompdf) - PDF Generation
- [Vite](https://vitejs.dev) - Next Generation Frontend Tooling

---

<div align="center">

**Built with ❤️ for Iranian Automotive Workshops**

**ساخته شده با ❤️ برای تعمیرگاه‌های خودرو ایران**

</div>
