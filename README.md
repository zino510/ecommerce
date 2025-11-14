# Ecommerce Platform - Laravel + Filament Admin

Aplikasi e-commerce lengkap dengan fitur produk, cart, checkout, orders, reviews, wishlist, dan admin panel berbasis Filament.

## ✨ Fitur Utama

### User Management
- Registrasi & Login dengan email
- Profile user dengan avatar dan alamat
- Role-based access control

### Product Management
- CRUD produk dengan multiple images
- Kategori produk
- Stock management
- Rating & reviews

### Shopping Features
- Shopping cart
- Wishlist
- Checkout & orders
- Order tracking
- Payment integration

### Admin Panel (Filament)
- Dashboard dengan analytics
- Manajemen Produk, Kategori, Users, Orders
- Reports & Inventory
- Payment management
- System logs

---

## 🚀 Quick Start

### 1. Clone Repository
```bash
git clone <repository-url>
cd ecommerce
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database
Edit `.env` dengan database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=your-host
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password
```

### 5. Run Migrations
```bash
php artisan migrate
php artisan db:seed
```

### 6. Build Assets
```bash
npm run build
```

### 7. Start Server
```bash
php artisan serve
```

Access aplikasi di `http://localhost:8000`

---

## 📊 Admin Panel

**URL:** `http://localhost:8000/admin`

**Navigation Groups:**
- **Manajemen Produk** - Products, Categories, Reviews
- **Penjualan** - Orders, Invoices
- **Promosi** - Coupons
- **Manajemen Pengguna** - Users, Wishlists
- **Sistem** - Analytics, Reports, Inventory, Payments, Customers, Logs, Settings

---

## 🗄️ Database Schema

### Core Tables
- `users` - User data
- `products` - Product listings
- `categories` - Product categories
- `product_images` - Product images
- `cart_items` - Shopping cart
- `orders` - Customer orders
- `order_items` - Order details
- `payments` - Payment records
- `reviews` - Product reviews
- `wishlists` - User wishlists
- `wishlist_items` - Wishlist details
- `coupons` - Discount coupons

---

## 🛠️ Tech Stack

- **Backend:** Laravel 10.x
- **Admin Panel:** Filament 3.x
- **Database:** MySQL
- **Frontend:** Blade + Tailwind CSS
- **Build Tool:** Vite
- **ORM:** Eloquent

---

## 📝 Environment Variables

See `.env.example` for all available configuration options.

Key variables:
```env
APP_NAME=Ecommerce
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
MAIL_MAILER=smtp
```

---

## 🤝 Contributing

1. Create a feature branch
2. Commit your changes
3. Push to the branch
4. Create a Pull Request

---

## 📄 License

This project is open source and available under the MIT license.

---

## 📞 Support

For issues and questions, please open an issue on GitHub.

