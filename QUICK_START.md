# Quick Start Guide - E-Commerce

## 🚀 Mulai dalam 5 Menit

### 1. Setup Awal

```bash
# Di command line/terminal
cd c:\laragon\www\ecommerce

# Install dependencies (jika belum)
composer install
npm install

# Setup database
php artisan migrate:fresh --seed

# Compile assets
npm run dev  # untuk development
# atau
npm run build  # untuk production
```

### 2. Jalankan Server

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server (untuk CSS/JS live reload)
npm run dev
```

Akses aplikasi di: `http://localhost:8000`

---

## 📍 URL Penting

### For Users (Pembeli)
| Halaman | URL | Catatan |
|---------|-----|---------|
| Homepage | `/` | Beranda dengan carousel |
| Daftar Produk | `/products` | Dengan filter & sorting |
| Detail Produk | `/product/{slug}` | Info lengkap produk |
| Keranjang | `/cart` | Login required |
| Checkout | `/checkout` | Login required |
| Pesanan | `/orders` | Login required |
| Wishlist | `/wishlist` | Login required |
| Profil | `/profile` | Login required |
| Login | `/login` | Untuk pembeli |
| Register | `/register` | Daftar akun baru |

### For Admins
| Halaman | URL | Catatan |
|---------|-----|---------|
| Admin Dashboard | `/admin` | Filament admin |
| Kelola Produk | `/admin/resources/products` | CRUD Produk |
| Kelola Pesanan | `/admin/resources/orders` | Lihat & manage orders |
| Kelola Users | `/admin/resources/users` | Manage user accounts |
| Analytics | `/admin/analytics` | Dashboard analytics |

---

## 🔑 Testing Accounts

### User Pembeli (Test Belanja)
```
Email: john@example.com
Password: password

atau daftar akun baru di /register
```

### Admin (Test Manage)
```
Email: admin@example.com
Password: password

Akses: /admin
```

---

## 🎯 Feature Highlights

### Untuk Pembeli ✨

**Belanja Produk**
1. Kunjungi homepage → Lihat featured products
2. Atau klik "Jelajahi Produk" → Browse dengan filter
3. Klik produk → Lihat detail + reviews
4. Tambah ke keranjang atau wishlist

**Checkout & Pembayaran**
1. Buka keranjang (`/cart`)
2. Review items
3. Klik "Lanjut ke Checkout"
4. Pilih alamat pengiriman
5. Pilih metode pengiriman & pembayaran
6. Konfirmasi pesanan

**Track Pesanan**
1. Login → Klik "Pesanan Saya"
2. Lihat status pesanan
3. Klik pesanan → Lihat tracking & detail
4. Setelah delivered → Beri review

**Kelola Akun**
1. Login → Klik nama user di navbar
2. Ubah profil, password, alamat
3. Lihat riwayat pesanan & wishlist

### Untuk Admin 👨‍💼

**Dashboard**
- Lihat analytics & metrics
- Sales chart
- Order statistics

**Kelola Produk**
- Create, read, update, delete produk
- Upload gambar
- Set harga & stok
- Publish/unpublish

**Kelola Pesanan**
- Lihat semua pesanan
- Update status
- Print invoice
- Handle returns

**Kelola Users**
- View customers
- Block/unblock
- Manage roles

---

## 🎨 Customization Tips

### Ubah Brand/Logo
1. Edit `resources/views/layouts/app.blade.php` - ubah logo di navbar
2. Edit `resources/views/homepage.blade.php` - ubah nama app di hero

### Ubah Warna
1. File: `resources/css/app.css`
2. Cari CSS variables di bagian `:root`
3. Ubah nilai warna

### Ubah Produk Sample
1. Login ke admin `/admin`
2. Klik "Products"
3. Tambah atau edit produk

### Ubah Email Notifications
1. Edit file di: `app/Mail/`
2. Atau di: `routes/web.php` untuk event listeners

---

## 🔧 Troubleshooting

### Problem: Halaman blank / 500 error
**Solution:**
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```

### Problem: Database error
**Solution:**
```bash
php artisan migrate:fresh --seed
```

### Problem: Assets tidak load (CSS/JS error)
**Solution:**
```bash
npm install
npm run dev
# Atau tunggu compile selesai
```

### Problem: Admin tidak bisa login
**Solution:**
```bash
# Create admin user
php artisan tinker
>>> User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password'), 'is_admin' => true])
```

### Problem: Email tidak terkirim
**Solution:**
1. Check `.env` file MAIL_* settings
2. Gunakan MailHog atau Mailtrap untuk testing
3. Atau gunakan Fake driver di `.env`:
   ```
   MAIL_DRIVER=log
   ```

---

## 📊 Database Structure

### Main Tables
- `users` - Data user
- `products` - Daftar produk
- `categories` - Kategori produk
- `product_images` - Gambar produk
- `orders` - Pesanan
- `order_items` - Item dalam pesanan
- `cart_items` - Item di keranjang
- `wishlist_items` - Item di wishlist
- `reviews` - Review produk
- `payments` - Pembayaran

---

## 🌐 Deployment Checklist

Sebelum deploy ke production:

- [ ] Update `.env` dengan production config
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_ENV=production`
- [ ] Run `php artisan optimize:clear`
- [ ] Run `npm run build` (bukan dev)
- [ ] Setup SSL certificate
- [ ] Setup database backup
- [ ] Configure email service (SendGrid, AWS SES, etc)
- [ ] Setup payment gateway (Midtrans, Stripe, etc)
- [ ] Setup CDN untuk assets
- [ ] Configure caching (Redis)
- [ ] Setup monitoring (Sentry, New Relic)
- [ ] Setup daily backups

---

## 📚 Useful Commands

```bash
# Database
php artisan migrate              # Run migrations
php artisan migrate:fresh --seed # Reset + seed
php artisan tinker              # Interactive shell

# Cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Assets
npm run dev                      # Development
npm run build                    # Production
npm run watch                    # Watch mode

# Queue
php artisan queue:work          # Start queue worker

# Testing
php artisan test                # Run tests
php artisan test --filter=test_name

# Code quality
composer analyze                # Static analysis
composer format                 # Format code
```

---

## 🆘 Dokumentasi Lengkap

Lihat file: `E_COMMERCE_GUIDE.md` untuk dokumentasi lengkap semua fitur.

---

## 👥 Support

Hubungi tim development untuk:
- Feature requests
- Bug reports
- Technical support

---

**Happy Coding!** 🎉
