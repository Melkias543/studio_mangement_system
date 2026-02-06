<div align="center">

  <h1>🎙️ Studio Management System</h1>
  <p><b>A modern, full‑stack platform for managing studio rentals</b> — studios, staff, equipment, bookings, analytics, and audit trails — built with Laravel and Filament.</p>

  <p>
    <img alt="Laravel" src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
    <img alt="PHP" src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white">
    <img alt="Filament" src="https://img.shields.io/badge/Filament-3.x-0EA5E9?style=for-the-badge">
    <img alt="MySQL" src="https://img.shields.io/badge/Database-MySQL%2FPostgreSQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white">
    <img alt="JWT" src="https://img.shields.io/badge/Auth-JWT-000000?style=for-the-badge">
    <img alt="License" src="https://img.shields.io/badge/License-MIT-10B981?style=for-the-badge">
  </p>

  <p>
    <b>Fast • Secure • Mobile‑first • Production‑ready</b>
  </p>

  <p>
    <a href="https://github.com/letera1/Studio-Management-System/issues">🐞 Report Bug</a> •
    <a href="https://github.com/letera1/Studio-Management-System/issues">✨ Request Feature</a>
  </p>
</div>

---

## 📚 Table of Contents

- [About](#-about)
- [Features](#-features)
  - [Studio Management](#studio-management)
  - [User Management](#user-management)
  - [Staff Management](#staff-management)
  - [Equipment Tracking](#equipment-tracking)
  - [Analytics Dashboard](#analytics-dashboard)
  - [Audit Trail](#audit-trail)
  - [API Endpoints](#api-endpoints)
- [Technology Stack](#-technology-stack)
- [System Architecture](#-system-architecture)
- [Installation](#-installation)
- [Configuration](#%EF%B8%8F-configuration)
- [Usage](#-usage)
- [API Documentation](#-api-documentation)
- [Core Components](#-core-components)
- [Security](#-security)
- [Project Structure](#-project-structure)
- [Testing & Build](#testing--build)
- [Contributing](#-contributing)
- [License](#-license)
- [Support](#-support)

---

## 🎯 About

The Studio Management System is a comprehensive web‑based platform built on Laravel 11 and Filament PHP 3 for end‑to‑end management of studio rental operations. It provides a modern, responsive admin interface to manage studios, users, staff, equipment, bookings, and real‑time analytics — with full audit logging for compliance.

Purpose:
- Manage the full lifecycle of studio rentals
- Centralize data for locations, staff, and equipment
- Track bookings, revenue, and growth
- Maintain immutable audit logs for accountability

---

## ✨ Features

### Studio Management
- Create and manage multiple studio locations
- Upload multiple images per studio
- Set hourly rates and track status (Active, Inactive, Under Maintenance, Closed)
- Location‑based organization with descriptions

### User Management
- User account creation and profile management
- Studio assignment for admin users
- Block/unblock users
- Role‑based access control (Super Admin, Admin, User)

### Staff Management
- Staff profile creation with role assignment
- Hourly rate and compensation tracking
- Active/suspended status
- Studio‑staff relationship management

### Equipment Tracking
- Per‑studio equipment inventory
- Quantity tracking
- Equipment assignment to specific studios

### Analytics Dashboard
- Platform stats: users, studios, bookings, revenue
- Revenue trends (6‑month bar chart)
- Booking growth (6‑month line chart)
- Revenue by studio (dual‑axis chart)
- Weekly revenue insights (12‑week multi‑line chart)

### Audit Trail
- Automatic activity logging for all CRUD operations
- Immutable audit records
- Advanced filters by target type, user, date range, and recent periods
- Color‑coded activity visualization with full‑text search

### API Endpoints
- RESTful API for all resources
- JWT authentication
- Role‑based middleware protection
- Review system integration

---

## 🛠 Technology Stack

| Component        | Technology            | Purpose                                  |
|-----------------|-----------------------|------------------------------------------|
| Framework       | Laravel 11.x          | Core backend framework                   |
| Admin Panel     | Filament PHP 3.x      | CRUD resources and admin UI              |
| Database        | MySQL / PostgreSQL    | Persistent data storage                  |
| ORM             | Eloquent              | Models, relationships, scopes            |
| Audit Logging   | Spatie Activity Log   | Automatic activity tracking              |
| Scheduler       | Laravel Scheduler     | Background/cron tasks                    |
| Cache           | Laravel Cache         | Temporary data with TTL                  |
| Files           | Laravel Storage       | Images, documents                        |
| Auth            | JWT                   | Token‑based API authentication           |

---

## 🏗 System Architecture

```mermaid
flowchart LR
  subgraph "Client"
    A[Admin User]
  end

  subgraph "Web App (Laravel + Filament)"
    B[Filament Resources & Pages]
    C[Controllers / Services]
    D[Policies & Middleware]
    E[Spatie Activity Log]
    F[Analytics Widgets]
  end

  subgraph "Data Layer"
    G[(MySQL/PostgreSQL)]
    H[(Cache)]
    I[(Storage)]
  end

  A --> B
  B --> C
  C --> G
  C --> H
  C --> I
  C --> D
  C --> E
  F --> G
  E -.->|immutable| G
```

---

## 📦 Installation

Prerequisites:
- PHP >= 8.2, Composer 2.x
- MySQL/PostgreSQL
- Node.js & npm (for asset build)

Steps:
```bash
# 1) Clone
git clone https://github.com/letera1/Studio-Management-System.git
cd Studio-Management-System/Backend

# 2) Install dependencies
composer install
npm install

# 3) Environment
cp .env.example .env
php artisan key:generate

# 4) Configure database in .env, then:
php artisan migrate
php artisan db:seed          # optional

# 5) Storage symlink
php artisan storage:link

# 6) Build frontend assets
npm run build

# 7) Run dev server
php artisan serve            # http://localhost:8000
```

Access the admin panel: http://localhost:8000/admin

---

## ⚙️ Configuration

Filament (config/filament.php)
- Path: `/admin`
- Auth: Laravel’s default
- Dark mode + i18n support

Activity Logging (config/activitylog.php)
- Per‑model log names, configurable retention
- Logs all attributes by default

Task Scheduling (cron)
```cron
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

---

## 📖 Usage

Admin Panel
1. Navigate to `/admin`
2. Sign in with your credentials
3. Use the sidebar to access resources (Studios, Users, Staff, Equipment, Bookings, Analytics, Audit Logs)

Managing Studios
- Create new studios, upload images, set hourly rates, and configure status
- Edit or view existing studios via the table actions

Viewing Analytics
- Dashboard → platform KPIs, trends, and comparisons

Audit Logs
- Read‑only, immutable records of all actions
- Filter by user, target type, date range, or recent periods

---

## 🌐 API Documentation

Base URL: `http://localhost:8000`

Auth
```http
POST /api/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}

POST /api/logout
Authorization: Bearer {token}

GET /api/me
Authorization: Bearer {token}
```

Users (Super Admin)
```http
GET    /api/admin/users                 # list
GET    /api/admin/users/{id}            # show
POST   /api/admin/users                 # create
PUT    /api/admin/users/{id}            # update
PATCH  /api/admin/users/{id}/block      # block
PATCH  /api/admin/users/{id}/unblock    # unblock
DELETE /api/admin/users/{id}            # delete
```

Studios (Super Admin)
```http
POST /api/admin/studio
Content-Type: application/json
Authorization: Bearer {token}

{
  "name": "Studio A",
  "location": "123 Main St",
  "status": "Active",
  "hourly_rate": 50.00,
  "description": "Professional recording studio"
}

PUT /api/admin/studio/{id}
Authorization: Bearer {token}
```

Equipment (Admin & Super Admin)
```http
GET    /api/equipments
GET    /api/equipment/{id}
POST   /api/equipment
PUT    /api/equipment/{id}
DELETE /api/equipment/{id}
Authorization: Bearer {token}
```

Reviews
```http
POST   /api/review
GET    /api/review/{id}
GET    /api/reviews
PUT    /api/review/{id}
DELETE /api/review/{id}
```

> JWT is required for protected routes. Role‑based middleware enforces permissions.

---

## 🧩 Core Components

Resource Pattern (Filament)
1. Forms: inputs, validation rules
2. Tables: columns, filters, actions
3. Pages: List/Create/Edit routes per resource

Key Resources
- UserResource — account management
- StudioResource — studio locations, images, rates, status
- StaffProfileResource — staff roles, rates, status
- EquipmentResource — inventory per studio
- ActivityLogResource — read‑only audit logs
- Dashboards & Widgets — KPIs and charts

Data Flow
1. Admin action in Filament UI
2. Request handled by Resource/Controller
3. Validation executes
4. Eloquent persists changes
5. Spatie Activity Log records action
6. UI confirms success

---

## 🔒 Security

Access Control
- Role‑based permissions (Super Admin, Admin, User)
- User blocking (`is_blocked`)
- Staff suspension (`is_active`)
- API protected by JWT
- All security actions are logged

Audit Trail Immutability
- No manual log creation
- No edit or delete of activity logs
- No bulk actions on logs
- Dedicated read‑only views

---

## 🗂 Project Structure

```
Studio-Management-System/
  Backend/
    app/
      Filament/
        Resources/           # CRUD resources (Users, Studios, Staff, Equipment, Activity Log)
        Widgets/             # Analytics widgets
      Models/                # Eloquent models (User, Studio, StaffProfile, Equipment, Booking, Activity...)
      Http/
        Controllers/         # API controllers
        Middleware/          # Role-based access
    config/
    database/
      migrations/
      seeders/
    routes/
      api.php                # REST API routes
      web.php
    public/
    resources/
    tests/
```

---

## 🧪 Testing & Build

Backend
```bash
cd Backend
composer test
```

Optimize for production
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

---

## 🤝 Contributing

Contributions are welcome!

1. Fork the repository
2. Create a feature branch: `git checkout -b feat/your-feature`
3. Commit: `git commit -m "feat: add your feature"`
4. Push: `git push origin feat/your-feature`
5. Open a Pull Request

Please follow the existing code style and include tests/Docs where relevant.

## 📞 Support

Questions, suggestions, or issues?  
Open an issue or email: melkiasapo@gmail.com
