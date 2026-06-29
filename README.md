# 📦 Gestion Stock

A full-featured **Stock Management System** built with **Laravel 10**, featuring multilingual support (Arabic, French, English with RTL), role-based access control, an interactive TUI Calendar, and a clean Viho Admin dashboard.

---

## ✨ Features

- **Dashboard** — KPI cards (total products, categories, total quantity, low-stock alerts), IN vs OUT chart for the last 7 days, and a recent movements feed
- **Product Management** — CRUD with category assignment, dimensions (length × width × thickness), minimum quantity threshold, image upload, and active/inactive status
- **Category Management** — Simple CRUD with status toggle
- **Stock Movements**
  - **Stock IN** — Record entries with bon number, entry date, quantity, and bon image upload
  - **Stock OUT** — Record exits with bon number, block number, exit date, pricing (total / paid / rest), and bon image upload
  - **History** — Tabbed DataTables view separating IN and OUT movements with per-product and per-user filters
  - **Edit / Delete** — Full CRUD on individual movements
- **Calendar** — TUI Calendar integration showing stock IN events (green), stock OUT events (red), and live low-stock alerts (orange) on today's date
- **User Management** — CRUD for users with avatar upload, phone, and status toggle
- **Role-Based Access Control** — Powered by [Spatie Laravel Permission](https://github.com/spatie/laravel-permission) with three built-in roles: `Admin`, `Stock Manager`, `Employee`
- **Multilingual (i18n)** — English 🇬🇧 / French 🇫🇷 / Arabic 🇲🇦 with full RTL support; language switchable per session
- **Profile & Password** — Users can update their profile and change their password
- **Global Search** — Cross-entity search across products, categories, and movements
- **Docker Ready** — Production Dockerfile + `docker-compose.yml` with Nginx, PHP-FPM 8.2, and MySQL 8

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 10, PHP 8.1+ |
| Auth & Roles | Laravel Breeze + Spatie Permission |
| Frontend | Blade, Tailwind CSS 3, Alpine.js, Vite |
| UI Template | Viho Admin |
| DataTables | jQuery DataTables |
| Calendar | TUI Calendar |
| Rich Text | CKEditor |
| Database | MySQL 8 |
| Deployment | Docker, Nginx |

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── CategoryController.php
│   │   ├── StockMovementController.php
│   │   ├── CalendarController.php
│   │   ├── UserController.php
│   │   ├── SearchController.php
│   │   └── Auth/
│   ├── Middleware/
│   │   └── SetLocale.php
│   └── Requests/
├── Models/
│   ├── User.php
│   ├── Product.php
│   ├── Category.php
│   └── StockMovement.php
└── Helpers/
    └── route.php

database/
├── migrations/
└── seeders/
    ├── DatabaseSeeder.php     # Seeds roles + default admin
    ├── RoleSeeder.php
    └── CategorySeeder.php

routes/
├── web.php                    # Main authenticated routes
├── admin_web.php              # Starter kit / layout preview routes
└── auth.php
```

---

## 🗄 Database Schema

### `users`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| name | string | |
| email | string | unique |
| phone | string | nullable |
| avatar | string | nullable |
| status | boolean | default true |

### `categories`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| name | string | |
| description | text | nullable |
| status | boolean | default true |

### `products`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| category_id | FK | cascades on delete |
| name | string | |
| description | string(255) | nullable |
| quantity | decimal(15,2) | current stock |
| minimum_quantity | decimal(8,2) | low-stock threshold |
| length / width / thickness | decimal(8,2) | nullable dimensions |
| location | string | nullable |
| image | string | nullable |
| status | boolean | |

### `stock_movements`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| product_id | FK | |
| user_id | FK | |
| type | enum | `IN`, `OUT`, `ADJUSTMENT` |
| bon_number | string | nullable |
| block_number | string | nullable |
| image_bon_entree | string | nullable |
| image_bon_sortie | string | nullable |
| date_entre_stock | date | nullable |
| date_sortee_stock | date | nullable |
| quantity | decimal(15,2) | |
| stock_before | decimal(15,2) | snapshot before movement |
| stock_after | decimal(15,2) | snapshot after movement |
| price_total | decimal(15,2) | nullable |
| price_paid | decimal(15,2) | nullable |
| price_rest | decimal(15,2) | nullable |
| reason | string | nullable |

---

## 🚀 Getting Started

### Requirements

- PHP ≥ 8.1
- Composer
- Node.js ≥ 18 + npm
- MySQL 8

### Local Setup

```bash
# 1. Clone and install PHP dependencies
git clone <repository-url>
cd "Gestion Stock"
composer install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Configure your database in .env
DB_DATABASE=gestion_stock
DB_USERNAME=root
DB_PASSWORD=

# 4. Run migrations and seed default data
php artisan migrate --seed

# 5. Build frontend assets
npm install
npm run build

# 6. Link storage for uploaded images
php artisan storage:link

# 7. Start development server
php artisan serve
```

Access the app at `http://localhost:8000`

**Default admin credentials:**
```
Email:    admin@stock.com
Password: 12345678
```

---

## 🐳 Docker Deployment

```bash
# Copy and configure production env
cp .env.prod .env

# Build and start all services (app, Nginx, MySQL)
docker-compose up -d --build

# First-time: run migrations inside the container
docker exec riadstone_app php artisan migrate --seed
docker exec riadstone_app php artisan storage:link
```

Services:
- **App** → PHP-FPM 8.2 (`riadstone_app`)
- **Web** → Nginx Alpine on port 80 (`riadstone_nginx`)
- **DB** → MySQL 8 on port 3306 (`riadstone_db`)

---

## 🌐 Multilingual Support

The app supports three languages switchable at runtime:

| Language | Code | Direction |
|----------|------|-----------|
| English | `en` | LTR |
| French | `fr` | LTR |
| Arabic | `ar` | RTL ← |

Switch language via the navbar language switcher. The selected locale is stored in the session. RTL layout adjusts automatically when Arabic is active.

---

## 👥 Roles & Permissions

| Role | Description |
|------|-------------|
| **Admin** | Full access to all modules including user management |
| **Stock Manager** | Manages products, categories, and stock movements |
| **Employee** | Read-only or limited movement recording access |

Roles are managed via Spatie Laravel Permission and can be extended through the `roles` and `permissions` tables.

---

## 📸 Key Modules

### Dashboard
Real-time KPIs including total products, categories, current stock quantity, and low-stock count. Includes a 7-day bar chart comparing IN vs OUT movement volumes and a recent activity feed.

### Stock Calendar
TUI Calendar view showing all stock movements as color-coded events:
- 🟢 **Green** — Stock IN entries (by entry date)
- 🔴 **Red** — Stock OUT exits (by exit date)
- 🟡 **Orange** — Low-stock alerts (products at or below minimum quantity, shown on today)

### Stock History
Tabbed DataTables interface separating IN and OUT movements. Supports filtering by product and user, with full pagination and search.

---

## 📄 License

This project is proprietary. All rights reserved.

---

## 👨‍💻 Author

**Mohamed Amine Belfencha** — Full-Stack Developer & Graphic Designer  
[LinkedIn](https://www.linkedin.com/in/medamene/) · [Behance](https://behance.net/Medamene/)
