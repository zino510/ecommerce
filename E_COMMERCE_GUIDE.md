# E-Commerce User Pages - Panduan Lengkap

## 📋 Ringkasan

Anda sekarang memiliki aplikasi e-commerce yang lengkap dengan fitur-fitur modern seperti Shopee dan Tokopedia. Dokumentasi ini menjelaskan semua halaman dan fitur yang tersedia untuk user (pembeli).

---

## 🏪 Struktur Aplikasi

### Teknologi yang Digunakan
- **Framework**: Laravel 10.x
- **Template Engine**: Blade
- **Styling**: Tailwind CSS
- **Database**: MySQL 8.0+
- **Admin Panel**: Filament 3.x (terpisah dari halaman user)

---

## 📄 Daftar Halaman User

### 1. **Homepage (`/`)**
**File**: `resources/views/homepage.blade.php`

Fitur:
- ✅ Hero carousel banner dengan auto-slide (5 detik)
- ✅ 4 feature cards (pengiriman cepat, pembayaran aman, garansi uang kembali, support 24/7)
- ✅ 8 kategori produk dengan hover effect
- ✅ Featured products grid dengan rating dan harga
- ✅ Testimonial section dari 3 pembeli
- ✅ CTA (Call To Action) section
- ✅ Responsive design untuk mobile, tablet, desktop

**Route**: 
```
GET / -> ProductController@index
```

---

### 2. **Daftar Produk (`/products` atau `/`)**
**File**: `resources/views/products/index.blade.php`

Fitur:
- ✅ Hero search bar dengan gradient background
- ✅ Quick link kategori (sticky top)
- ✅ Sidebar filter:
  - Search produk
  - Filter kategori
  - Filter kondisi barang (baru, seperti baru, bagus, cukup baik)
  - Filter rentang harga
  - Filter rating minimum
  - Filter reviews
- ✅ Sorting options:
  - Latest (terbaru)
  - Oldest (terlama)
  - Price Low to High
  - Price High to Low
  - Most Popular
  - Best Rating
- ✅ Pagination (12 produk per halaman)
- ✅ Product card dengan:
  - Gambar produk
  - Nama produk
  - Rating & jumlah ulasan
  - Harga
  - Status stok
  - Quick add to cart button

**Route**:
```
GET /products -> ProductController@index
GET / -> ProductController@index
GET /search -> ProductController@index
GET /category/{categoryId}/products -> ProductController@getByCategory
```

---

### 3. **Detail Produk (`/product/{slug}`)**
**File**: `resources/views/products/show.blade.php`

Fitur:
- ✅ Breadcrumb navigation
- ✅ Product gallery dengan:
  - Main image viewer (besar)
  - Thumbnail navigation (klik untuk ganti gambar)
- ✅ Informasi produk:
  - Judul produk
  - Kategori
  - Rating & jumlah review
  - Harga besar
  - Stok tersedia
  - Deskripsi lengkap
  - Lokasi & berat produk
  - Kondisi barang (badge)
- ✅ Seller info card:
  - Nama seller
  - Total produk seller
  - Link ke toko seller
- ✅ Add to cart dengan quantity control (tombol + / -)
- ✅ Wishlist button (hati icon, toggle)
- ✅ Related products (4 produk dari kategori yang sama)
- ✅ Reviews section:
  - Daftar ulasan dari pembeli lain
  - Rating distribution
  - Filter review berdasarkan rating
  - Pagination untuk reviews
- ✅ User review (jika user sudah membeli produk)

**Route**:
```
GET /product/{slug} -> ProductController@show
```

---

### 4. **Keranjang Belanja (`/cart`)**
**File**: `resources/views/cart/index.blade.php`

Fitur:
- ✅ Daftar items di keranjang dengan:
  - Gambar produk (thumbnail)
  - Nama produk
  - Harga per unit
  - Quantity control (tombol +/-, input qty)
  - Subtotal per item
  - Tombol hapus per item
- ✅ Ringkasan pesanan di sidebar:
  - Jumlah produk
  - Subtotal
  - Form kupon/promo code
  - Diskon (jika ada)
  - Biaya pengiriman (dihitung saat checkout)
  - Total price
  - Tombol "Lanjut ke Checkout"
  - Tombol "Lanjut Belanja"
- ✅ Tombol "Kosongkan Keranjang"
- ✅ Empty state jika keranjang kosong
- ✅ Auto-update harga saat quantity berubah

**Route**:
```
GET /cart -> CartController@index
POST /cart/add/{productId} -> CartController@add
PATCH /cart/update/{cartItemId} -> CartController@update
DELETE /cart/remove/{cartItemId} -> CartController@remove
POST /cart/clear -> CartController@clear
GET /cart/summary -> CartController@getSummary
```

---

### 5. **Checkout (`/checkout`)**
**File**: `resources/views/checkout/index.blade.php`

Fitur:
- ✅ Progress indicator (3 steps)
- ✅ **Step 1: Alamat Pengiriman**
  - Daftar alamat tersimpan (radio select)
  - Form tambah alamat baru:
    - Nama penerima
    - No. Telepon
    - Alamat lengkap
    - Provinsi
    - Kota/Kabupaten
    - Kecamatan
    - Kode pos
- ✅ **Step 2: Metode Pengiriman**
  - 3 opsi pengiriman:
    1. Standar (3-5 hari, Rp 20.000)
    2. Express (1-2 hari, Rp 50.000)
    3. Same Day (hari yang sama, Rp 100.000)
  - Dinamis update total price
- ✅ **Step 3: Metode Pembayaran**
  - 4 opsi pembayaran:
    1. Transfer Bank
    2. Kartu Kredit/Debit
    3. E-Wallet
    4. COD (Bayar di Tempat)
- ✅ Catatan pesanan (opsional)
- ✅ Order summary sidebar:
  - Daftar items (dengan qty dan subtotal)
  - Subtotal
  - Diskon
  - Biaya pengiriman
  - Total price (real-time update)
- ✅ Tombol "Konfirmasi Pesanan"
- ✅ Tombol "Kembali ke Keranjang"

**Route**:
```
GET /checkout -> CheckoutController@index
POST /checkout -> CheckoutController@store
```

---

### 6. **Riwayat Pesanan (`/orders`)**
**File**: `resources/views/orders/index.blade.php`

Fitur:
- ✅ Daftar semua pesanan user dengan:
  - Order number (#)
  - Tanggal pemesanan
  - Total amount (rupiah)
  - Status pesanan (pending, processing, shipped, delivered, cancelled)
  - Link ke detail pesanan
- ✅ Pagination (10 pesanan per halaman)
- ✅ Empty state jika belum ada pesanan
- ✅ Filter status (opsional)
- ✅ Sort by date (newest/oldest)

**Route**:
```
GET /orders -> OrderController@index
```

---

### 7. **Detail Pesanan (`/orders/{id}`)**
**File**: `resources/views/orders/show.blade.php`

Fitur:
- ✅ Order header:
  - Order number
  - Tanggal pemesanan
  - Status pesanan dengan timeline
  - Estimated delivery date
- ✅ Shipping info:
  - Nama penerima
  - Alamat lengkap
  - No. telepon
  - Kurir yang digunakan
  - Tracking number (jika ada)
  - Link tracking eksternal
- ✅ Order items:
  - Daftar produk yang dipesan
  - Quantity
  - Harga per unit
  - Subtotal
  - Link ke detail produk
  - Review button (jika pesanan delivered)
- ✅ Payment info:
  - Metode pembayaran
  - Subtotal
  - Biaya pengiriman
  - Diskon
  - Total amount
  - Bukti pembayaran (jika ada)
- ✅ Actions:
  - Tombol "Reorder" (ubah qty dan add to cart)
  - Tombol "Review Produk"
  - Tombol download invoice
  - Tombol hubungi seller
  - Tombol hubungi customer service

**Route**:
```
GET /orders/{id} -> OrderController@show
POST /orders/{id}/reorder -> OrderController@reorder
GET /orders/{id}/invoice -> OrderController@invoice
```

---

### 8. **Wishlist (`/wishlist`)**
**File**: `resources/views/wishlist/index.blade.php`

Fitur:
- ✅ Daftar produk favorit user
- ✅ Product card dengan:
  - Gambar produk
  - Nama produk
  - Harga
  - Rating
  - Tombol "Lihat" (go to detail)
  - Tombol "Tambah ke Keranjang"
  - Tombol "Hapus dari Wishlist"
- ✅ Grid layout (responsive)
- ✅ Empty state jika wishlist kosong
- ✅ Counter wishlist di navbar
- ✅ Sort options (newest, price low, price high, rating)
- ✅ Filter by price range (opsional)

**Route**:
```
GET /wishlist -> WishlistController@index
POST /wishlist/add/{productId} -> WishlistController@add
DELETE /wishlist/remove/{productId} -> WishlistController@remove
POST /wishlist/move-to-cart/{productId} -> WishlistController@moveToCart
```

---

### 9. **Review & Rating (`/orders/{orderId}/review`)**
**File**: `resources/views/reviews/create.blade.php` & `edit.blade.php`

Fitur:
- ✅ Form review untuk produk yang sudah dibeli:
  - Rating stars (1-5)
  - Review text (max 500 karakter)
  - Upload foto produk (max 3 foto)
  - Anonymous review option
- ✅ Lihat review dari user lain:
  - Filter by rating
  - Sort by helpful/newest
  - Helpful counter (useful button)
- ✅ Edit review yang sudah dibuat
- ✅ Delete review

**Route**:
```
GET /orders/{orderId}/products/{productId}/review/create -> ReviewController@create
POST /orders/{orderId}/products/{productId}/review -> ReviewController@store
GET /reviews/{id}/edit -> ReviewController@edit
PUT /reviews/{id} -> ReviewController@update
DELETE /reviews/{id} -> ReviewController@destroy
GET /products/{id}/reviews -> ReviewController@productReviews
```

---

### 10. **User Profile (`/profile`)**
**File**: `resources/views/profile/edit.blade.php`

Fitur:
- ✅ **Tab: Informasi Profil**
  - Edit nama
  - Edit email
  - Edit no. telepon
  - Edit foto profil
  - Edit tanggal lahir
  - Edit jenis kelamin
- ✅ **Tab: Keamanan**
  - Ubah password
  - Two-factor authentication (opsional)
  - Active sessions management
- ✅ **Tab: Alamat Pengiriman**
  - Daftar semua alamat tersimpan
  - Tandai alamat utama
  - Edit alamat
  - Hapus alamat
  - Form tambah alamat baru
- ✅ **Tab: Preferensi**
  - Notifikasi email preferences
  - SMS notification preferences
  - Newsletter subscription
  - Privacy settings
- ✅ **Tab: Data Akun**
  - Download data pribadi (GDPR)
  - Hapus akun permanen

**Route**:
```
GET /profile -> ProfileController@edit
PUT /profile -> ProfileController@update
PUT /profile/password -> ProfileController@updatePassword
DELETE /profile -> ProfileController@destroy
GET /profile/addresses -> AddressController@index
POST /profile/addresses -> AddressController@store
PUT /profile/addresses/{id} -> AddressController@update
DELETE /profile/addresses/{id} -> AddressController@destroy
```

---

## 🔐 Authentication Pages

### Login (`/login`)
- ✅ Email/username input
- ✅ Password input
- ✅ Remember me checkbox
- ✅ Forgot password link
- ✅ Social login (Google, Facebook) - opsional
- ✅ Redirect to home setelah login

**Route**:
```
GET /login -> LoginController@show
POST /login -> LoginController@store
```

### Register (`/register`)
- ✅ Nama input
- ✅ Email input
- ✅ Password input
- ✅ Confirm password input
- ✅ Terms & conditions checkbox
- ✅ Link ke login
- ✅ Email verification

**Route**:
```
GET /register -> RegisterController@show
POST /register -> RegisterController@store
```

### Forgot Password (`/forgot-password`)
- ✅ Email input
- ✅ Send reset link button
- ✅ Message confirmation

---

## 🎨 Components & Features

### Navbar
- ✅ Logo/brand name
- ✅ Search bar (sticky top)
- ✅ Category menu (dropdown)
- ✅ Cart icon dengan counter
- ✅ Wishlist icon dengan counter
- ✅ User menu (login/profile/logout)
- ✅ Mobile hamburger menu
- ✅ Dark mode toggle (opsional)

### Footer
- ✅ Company info
- ✅ Links grouping:
  - Customer Service
  - About Us
  - Sell at E-Shop
  - Help Center
  - Contact Us
- ✅ Social media links
- ✅ Payment method icons
- ✅ Newsletter subscription form
- ✅ Copyright info
- ✅ Live chat widget

### Product Card
- ✅ Product image
- ✅ Product name (2-line truncate)
- ✅ Rating & review count
- ✅ Price formatted (Rp)
- ✅ Stock status badge
- ✅ Discount badge (jika ada)
- ✅ Hover effect (shadow, scale)
- ✅ Quick actions (add to cart, wishlist)

### Modals
- ✅ Confirm delete modal
- ✅ Size/variant selector (jika ada)
- ✅ Share product modal
- ✅ Report product modal

---

## 🛠️ Controllers & Methods

### ProductController
```php
- index()          // List produk dengan filter & sort
- show()           // Detail produk
- getByCategory()  // Produk by kategori
- search()         // Search produk
```

### CartController
```php
- index()        // Lihat keranjang
- add()          // Tambah ke keranjang
- update()       // Update qty
- remove()       // Hapus item
- clear()        // Kosongkan keranjang
- getSummary()   // Get cart summary (API)
- applyCoupon()  // Terapkan kupon
```

### CheckoutController
```php
- index()    // Show checkout form
- store()    // Create order
```

### OrderController
```php
- index()     // List pesanan user
- show()      // Detail pesanan
- reorder()   // Reorder previous order
- invoice()   // Download invoice
- track()     // Real-time tracking
```

### WishlistController
```php
- index()       // Lihat wishlist
- add()         // Tambah ke wishlist
- remove()      // Hapus dari wishlist
- moveToCart()  // Pindah ke keranjang
```

### ReviewController
```php
- create()  // Form review
- store()   // Simpan review
- edit()    // Edit review
- update()  // Update review
- destroy() // Hapus review
```

### ProfileController
```php
- edit()              // Edit form
- update()            // Update profil
- updatePassword()    // Ubah password
- destroy()           // Delete account
```

---

## 📱 Responsive Design

Semua halaman dirancang responsive untuk:
- ✅ Mobile (320px - 640px)
- ✅ Tablet (640px - 1024px)
- ✅ Desktop (1024px+)

Menggunakan Tailwind CSS breakpoints:
- `sm:` (640px)
- `md:` (768px)
- `lg:` (1024px)
- `xl:` (1280px)

---

## 🎯 User Experience Features

### Search & Navigation
- ✅ Autocomplete search
- ✅ Breadcrumb navigation
- ✅ Back button
- ✅ Pagination with page numbers
- ✅ Infinite scroll (opsional)

### Performance
- ✅ Image lazy loading
- ✅ CSS/JS minification
- ✅ Caching headers
- ✅ CDN untuk assets statis
- ✅ Database query optimization (eager loading)

### Accessibility
- ✅ ARIA labels
- ✅ Keyboard navigation
- ✅ Color contrast compliance
- ✅ Screen reader friendly
- ✅ Alt text untuk images

### Security
- ✅ CSRF protection
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS protection (Blade escaping)
- ✅ Authentication middleware
- ✅ Authorization policies

---

## 📊 Data Flow

```
User -> Homepage
       -> Product List (dengan filter & sort)
       -> Product Detail
       -> Add to Cart/Wishlist
       -> Cart Page
       -> Checkout
       -> Payment
       -> Order Confirmation
       -> Order History
       -> Order Detail
       -> Review Produk
       -> Profile Management
```

---

## 🚀 Fitur Tambahan (Advanced)

### Wishlist Features
- ✅ Share wishlist ke teman
- ✅ Multiple wishlist (koleksi)
- ✅ Price drop notification

### Cart Features
- ✅ Save for later (pindah ke wishlist)
- ✅ Coupon/promo code application
- ✅ Bulk discount calculation
- ✅ Stock reservation (jika checkout pending)

### Order Features
- ✅ Real-time order tracking
- ✅ Push notification untuk status update
- ✅ Email notification untuk setiap status
- ✅ Order cancellation request
- ✅ Return/refund process
- ✅ Invoice download (PDF)

### Review Features
- ✅ Photo review
- ✅ Video review (upload)
- ✅ Helpful counter
- ✅ Seller response ke review
- ✅ Review verification (verified purchase badge)

---

## 📧 Email Notifications

User akan menerima email untuk:
- ✅ Confirm email pada registration
- ✅ Reset password
- ✅ Order confirmation
- ✅ Order shipped
- ✅ Order delivered
- ✅ Review reminder
- ✅ Wishlist price drop
- ✅ Newsletter (jika subscribed)

---

## 🔔 Push Notifications

Real-time notifications untuk:
- ✅ Order status update
- ✅ New product in wishlist category
- ✅ Price drop alert
- ✅ Restock notification
- ✅ Seller response to review

---

## 🎮 Testing Credentials

Untuk test aplikasi:
```
Email: user@example.com
Password: password

Admin Email: admin@example.com
Password: password
```

---

## 📚 API Endpoints (Jika diperlukan)

```
GET    /api/products
GET    /api/products/{id}
GET    /api/categories
GET    /api/cart
POST   /api/cart/add
PUT    /api/cart/{id}
DELETE /api/cart/{id}
GET    /api/wishlist
POST   /api/wishlist/add
DELETE /api/wishlist/{id}
GET    /api/orders
GET    /api/orders/{id}
POST   /api/reviews
GET    /api/products/{id}/reviews
```

---

## ⚙️ Setup & Installation

```bash
# Clone repository
git clone <your-repo>
cd ecommerce

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate --seed

# Build assets
npm run build

# Start server
php artisan serve
```

---

## 📝 Notes

- Semua halaman sudah dilengkapi dengan error handling
- Flash messages untuk user feedback
- Form validation di frontend & backend
- Database transactions untuk critical operations
- Rate limiting untuk API endpoints
- SEO optimization (meta tags, schema markup)

---

## 📞 Support

Untuk pertanyaan atau bug report, silakan hubungi tim development atau buat issue di repository.

---

**Last Updated**: November 2024
**Version**: 1.0
