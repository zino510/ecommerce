# Ecommerce Platform - Laravel + Filament Admin

Aplikasi e-commerce lengkap dengan frontend user seperti Shopee/Tokopedia dan admin panel berbasis Filament.

## 📝 Update Terbaru

Baru ditambahkan (November 2024):
- ✨ **Homepage yang Menarik** - Carousel banner, featured products, categories, testimonials
- ✨ **Produk Listing** - Filter lengkap, sorting, pagination seperti Shopee
- ✨ **Shopping Experience Lengkap** - Cart, checkout dengan alamat & pembayaran, order tracking
- ✨ **User Features** - Wishlist, profile, review & rating
- ✨ **Dokumentasi Lengkap** - QUICK_START, E_COMMERCE_GUIDE, VIEW_STRUCTURE

## ✨ Fitur Utama

### 🛍️ Halaman User (Frontend)
- ✅ **Homepage** (`/`) - Carousel, featured products, categories, testimonials
- ✅ **Daftar Produk** (`/products`) - Filter, sort, pagination
- ✅ **Detail Produk** (`/product/{slug}`) - Gallery, review, seller info, wishlist
- ✅ **Keranjang** (`/cart`) - Quantity control, coupon, price calc
- ✅ **Checkout** (`/checkout`) - Alamat, metode pengiriman & pembayaran
- ✅ **Pesanan** (`/orders`, `/orders/{id}`) - Order tracking & detail
- ✅ **Wishlist** (`/wishlist`) - Produk favorit
- ✅ **Profil User** (`/profile`) - Edit info, password, alamat
- ✅ **Review** - Rating & review produk setelah beli
- ✅ **Auth** (`/login`, `/register`) - Login & register user

### 👨‍💼 User Management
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

## 📚 Dokumentasi

Dokumentasi lengkap tersedia dalam file-file berikut:

1. **[QUICK_START.md](QUICK_START.md)** ⭐ Mulai Di Sini
   - Setup awal & installation
   - URL penting
   - Testing credentials
   - Troubleshooting
   - 5 menit setup guide

2. **[E_COMMERCE_GUIDE.md](E_COMMERCE_GUIDE.md)** 📖 Dokumentasi Lengkap
   - Deskripsi detail setiap halaman
   - Fitur-fitur tersedia
   - Routes & controllers
   - Data flow
   - Email notifications
   - API endpoints

3. **[VIEW_STRUCTURE.md](VIEW_STRUCTURE.md)** 📁 Struktur File
   - Folder structure views
   - File details & locations
   - Features per page
   - How to access pages
   - List of components

4. **[SETUP.md](SETUP.md)** ⚙️ Setup Guide
   - Development setup
   - Production deployment
   - Environment configuration
   - Database setup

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
````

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

## 📋 Checklist - Halaman User yang Sudah Dibuat

✅ Homepage dengan carousel & featured products  
✅ Product listing dengan filter & sorting  
✅ Product detail dengan gallery & reviews  
✅ Shopping cart dengan quantity control  
✅ Checkout dengan 3 steps (alamat, shipping, payment)  
✅ Order management (list & detail)  
✅ Wishlist functionality  
✅ User profile management  
✅ Review & rating system  
✅ Authentication (login/register)  
✅ Responsive design (mobile, tablet, desktop)  
✅ Dark mode support (optional)  

---

## 📄 License

This project is open source and available under the MIT license.

---

## 📞 Support

For issues and questions, please open an issue on GitHub.

---

**Last Updated**: November 16, 2024  
**Version**: 1.0 - Fully Functional E-Commerce Platform


