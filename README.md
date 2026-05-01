# Farm Supply Inventory System (Laravel + Breeze)

Fully functional web-based Farm Supply Inventory System with role-based access:

- `Admin`: users, suppliers, reports, admin dashboard
- `Staff`: products, stock in/out inventory, POS sales, receipts, staff dashboard

## Stack

- Laravel `12.x` (latest compatible with local PHP 8.2)
- Laravel Breeze (Blade + Tailwind)
- MySQL (project configured in `.env.example`)
- DomPDF (`barryvdh/laravel-dompdf`) for PDF exports

## Step-by-Step Setup

1. Install dependencies:

```bash
composer install
npm install
```

2. Create environment file and app key:

```bash
cp .env.example .env
php artisan key:generate
```

3. Configure MySQL in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=farm_supply_inventory
DB_USERNAME=root
DB_PASSWORD=
```

4. Create DB and run migrations with seed data:

```bash
php artisan migrate --seed
```

5. Build frontend assets:

```bash
npm run build
```

6. Run app:

```bash
php artisan serve
```

Open: `http://127.0.0.1:8000`

## Seeded Accounts

- Admin: `admin@farm.local` / `password`
- Staff: `staff@farm.local` / `password`

## Role Redirect Flow

- Login/Register -> role-based redirect:
  - Admin -> `/admin/dashboard`
  - Staff -> `/staff/dashboard`

## Modules Implemented

1. Product Management (Staff CRUD)
- `name`, `category`, `price`, `stock`

2. Supplier Management (Admin CRUD)
- `name`, `contact`, `address`

3. Inventory Transactions (Staff)
- Stock In / Stock Out
- Auto stock updates
- Transaction logging (`IN`/`OUT`, quantity, date)

4. Sales POS (Staff)
- Multi-item selection
- Quantity + auto line/grand totals
- Sale + sale items persisted
- Stock-out and transaction entries auto-created
- Receipt generation

5. Reports (Admin)
- Report types: Sales, Inventory, Supplier, Low Stock
- Summary cards, table data, simple chart
- Export: Excel (CSV), PDF, Print

## Database Tables

- `users` (`role` enum `admin|staff`)
- `products`
- `suppliers`
- `transactions`
- `sales`
- `sale_items`

## Key File Structure

- Routes: `routes/web.php`
- Role middleware: `app/Http/Middleware/RoleMiddleware.php`
- Auth redirects:
  - `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
  - `app/Http/Controllers/Auth/RegisteredUserController.php`
- Admin controllers:
  - `app/Http/Controllers/Admin/DashboardController.php`
  - `app/Http/Controllers/Admin/UserController.php`
  - `app/Http/Controllers/Admin/SupplierController.php`
  - `app/Http/Controllers/Admin/ReportController.php`
- Staff controllers:
  - `app/Http/Controllers/Staff/DashboardController.php`
  - `app/Http/Controllers/Staff/ProductController.php`
  - `app/Http/Controllers/Staff/InventoryController.php`
  - `app/Http/Controllers/Staff/SaleController.php`
- Models:
  - `app/Models/User.php`, `Product.php`, `Supplier.php`, `Transaction.php`, `Sale.php`, `SaleItem.php`
- Views:
  - `resources/views/admin/*`
  - `resources/views/staff/*`
  - `resources/views/layouts/navigation.blade.php`
