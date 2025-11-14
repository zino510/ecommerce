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

- MySQL 8.0+
- Composer
- Node.js & npm (untuk Tailwind CSS)

## 🚀 Installation & Setup

### 1. Clone & Install Dependencies

```bash
cd c:\laragon\www\ecommerce
composer install
npm install
```

### 2. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` dan set database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=railway
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Database Setup

```bash
php artisan migrate
php artisan db:seed
```

### 4. Build Assets

```bash
npm run dev
```

Untuk production:
```bash
npm run build
```

### 5. Start Server

```bash
php artisan serve
```

Akses di: http://localhost:8000

## 👤 Default Login

Setelah seeding, gunakan:
- **Email**: admin@ecommerce.test
- **Password**: password

## 🗺️ URL & Routes

### Public Routes
- `/` - Homepage (product listing)
- `/products` - Product catalog dengan filter
- `/product/{slug}` - Product detail
- `/seller/{userId}` - Public seller profile
- `/search` - Search products

### Auth Routes (Login Required)
- `/dashboard` - User dashboard
- `/profile` - Edit profile
- `/cart` - Shopping cart
- `/checkout` - Checkout page
- `/orders` - Orders list
- `/order/{orderId}` - Order detail
- `/order/{orderId}/invoice` - Invoice
- `/wishlist` - Wishlist

### Admin Routes (Admin Only)
- `/admin` - Admin dashboard
- `/admin/products` - Manage products
- `/admin/categories` - Manage categories
- `/admin/orders` - Manage orders
- `/admin/users` - Manage users

## 📁 File Structure

```
app/
├── Models/              # Database models (Product, Order, User, etc)
├── Http/
│   ├── Controllers/     # Application controllers
│   ├── Requests/        # Form request validation
│   └── Middleware/      # Custom middleware
├── Filament/
│   └── Resources/       # Filament admin resources
└── Providers/           # Service providers

database/
├── migrations/          # Database migrations
├── seeders/             # Database seeders
└── factories/           # Model factories

resources/
├── views/               # Blade templates
├── css/                 # Tailwind CSS
└── js/                  # JavaScript

routes/
├── web.php              # Web routes
└── auth.php             # Auth routes (Breeze)

tests/                   # Test files
```

## 💾 Database Schema

### Core Tables
- `users` - User accounts
- `products` - Products untuk dijual
- `product_images` - Multiple images per product
- `categories` - Product categories
- `cart` - Shopping carts
- `cart_items` - Items dalam cart
- `orders` - Customer orders
- `order_items` - Items dalam order
- `addresses` - User shipping addresses
- `payments` - Payment records
- `reviews` - Product reviews
- `wishlist` - Wishlist per user
- `wishlist_items` - Items dalam wishlist

## ⚙️ Key Features Implementation

### 1. Product Management
- Produk dengan multiple images
- Search & filter by category, condition, price
- Stock tracking
- Status workflow

### 2. Cart System
- Database-backed cart
- Real-time quantity updates
- Automatic shipping fee calculation
- Item subtotal tracking

### 3. Order Processing
- Automated order creation dari cart
- Stock decrement on order
- Order status tracking
- Refund stock on cancellation

### 4. Payment Flow
- Placeholder payment controller (integrate Midtrans, Xendit, dll)
- Payment status tracking
- Order status update on successful payment

### 5. Reviews & Ratings
- Review hanya untuk delivered orders
- Average rating calculation
- Review listing

### 6. Wishlist
- Toggle wishlist dari product page
- Wishlist management
- Quick add-to-cart dari wishlist

## 🔧 Admin Panel (Filament)

Access: `/admin`

### Available Resources
- **Products** - List, create, edit, delete
- **Categories** - Manage product categories
- **Orders** - View order details, update status
- **Users** - Manage user accounts

## 🔐 Security Notes

⚠️ Sebelum production:
1. Update `.env` dengan strong `APP_KEY`
2. Set `APP_DEBUG=false`
3. Configure CORS di `config/cors.php`
4. Setup proper email configuration
5. Enable SSL/HTTPS
6. Add rate limiting untuk API endpoints
7. Implement proper payment gateway security

## 📈 Next Development Steps

1. ✅ Core e-commerce functionality (DONE)
2. Payment gateway integration (Midtrans/Xendit)
3. Email notifications (order confirmation, shipping, etc)
4. SMS notifications
5. Analytics & reporting
6. Seller dashboard
7. Product recommendations
8. Advanced search & filtering
9. Subscription/recurring products
10. Multi-vendor marketplace

---

**Last Updated**: November 13, 2025  
**Version**: 1.0.0 - Beta**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
