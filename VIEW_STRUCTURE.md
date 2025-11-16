# 📁 Struktur File View - E-Commerce User Pages

## Folder Structure

```
resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php          ← Main app layout
│   │   ├── navigation.blade.php   ← Navbar (Filament)
│   │   └── guest.blade.php        ← Guest layout (login/register)
│   │
│   ├── homepage.blade.php         ← Homepage dengan carousel ✨ BARU
│   │
│   ├── products/
│   │   ├── index.blade.php        ← Daftar produk dengan filter
│   │   ├── show.blade.php         ← Detail produk
│   │   ├── category.blade.php     ← Produk by kategori
│   │   └── index-old.blade.php    ← (deprecated)
│   │
│   ├── cart/
│   │   └── index.blade.php        ← Halaman keranjang belanja
│   │
│   ├── checkout/
│   │   ├── index.blade.php        ← Form checkout (alamat, shipping, payment)
│   │   ├── success.blade.php      ← Order berhasil (opsional)
│   │   └── payment.blade.php      ← Form pembayaran (opsional)
│   │
│   ├── orders/
│   │   ├── index.blade.php        ← Daftar pesanan user
│   │   ├── show.blade.php         ← Detail pesanan
│   │   └── invoice.blade.php      ← Invoice print
│   │
│   ├── wishlist/
│   │   └── index.blade.php        ← Daftar wishlist user
│   │
│   ├── reviews/
│   │   ├── create.blade.php       ← Form buat review
│   │   ├── edit.blade.php         ← Edit review
│   │   └── show.blade.php         ← Lihat reviews produk
│   │
│   ├── profile/
│   │   ├── edit.blade.php         ← Edit profil user
│   │   ├── show.blade.php         ← Lihat profil user
│   │   └── partials/
│   │       ├── update-profile-information-form.blade.php
│   │       ├── update-password-form.blade.php
│   │       └── delete-user-form.blade.php
│   │
│   ├── auth/
│   │   ├── login.blade.php        ← Login page
│   │   ├── register.blade.php     ← Register page
│   │   └── forgot-password.blade.php  ← Forgot password
│   │
│   ├── components/
│   │   ├── product-card.blade.php     ← Reusable product card
│   │   ├── review-card.blade.php      ← Review display
│   │   ├── rating-stars.blade.php     ← Rating display
│   │   └── pagination.blade.php       ← Custom pagination
│   │
│   ├── filament/                  ← Admin panel pages
│   │   ├── pages/
│   │   ├── resources/
│   │   └── widgets/
│   │
│   └── welcome.blade.php          ← Redirect ke homepage

```

---

## 📄 File Details & Routes

### 🏠 Homepage

**File**: `resources/views/homepage.blade.php`  
**Route**: `GET /` (via `ProductController@index`)  
**Features**:
- Carousel banner dengan 2 slides
- 4 feature cards
- 8 kategori produk
- 4 featured products
- 3 testimonials
- CTA section

**Created**: November 2024 ✨ NEW

---

### 🛍️ Product Listing

**File**: `resources/views/products/index.blade.php`  
**Route**: `GET /products` atau `GET /`  
**Controller**: `ProductController@index`  
**Features**:
- Hero search section
- Sticky category menu
- Sidebar filters (search, category, condition, price, rating, reviews)
- Sorting (6 options)
- Product grid (12 per page)
- Pagination

**Status**: ✅ Exist & Working

---

### 📦 Product Detail

**File**: `resources/views/products/show.blade.php`  
**Route**: `GET /product/{slug}`  
**Controller**: `ProductController@show`  
**Features**:
- Breadcrumb
- Image gallery dengan thumbnails
- Product info (title, category, rating, price, stock, description)
- Badges (condition, stock status)
- Seller info card
- Add to cart dengan quantity control
- Wishlist toggle
- Related products (4)
- Reviews section (5 per page)
- User review (jika sudah beli)

**Status**: ✅ Exist & Working

---

### 🛒 Shopping Cart

**File**: `resources/views/cart/index.blade.php`  
**Route**: `GET /cart`  
**Controller**: `CartController@index`  
**Middleware**: `auth`  
**Features**:
- Cart items list dengan:
  - Product image, name, price
  - Quantity control (±/input)
  - Subtotal
  - Delete button
- Order summary sidebar:
  - Item count
  - Subtotal
  - Coupon form
  - Discount
  - Shipping (calculated at checkout)
  - Total
- Action buttons (checkout, continue shopping, clear cart)
- Empty state

**Status**: ✅ Exist & Working

---

### 💳 Checkout

**File**: `resources/views/checkout/index.blade.php`  
**Route**: `GET/POST /checkout`  
**Controller**: `CheckoutController`  
**Middleware**: `auth`  
**Features**:
- Progress indicator (3 steps)
- Step 1: Shipping Address
  - Select from saved addresses
  - Form for new address
  - Address fields (name, phone, street, province, city, district, postal code)
- Step 2: Shipping Method
  - 3 options (standard, express, same day) dengan price
  - Dynamic total update
- Step 3: Payment Method
  - 4 options (bank transfer, card, ewallet, COD)
- Optional notes
- Order summary sidebar dengan real-time update
- Action buttons (confirm, back to cart)

**Status**: ✅ Exist & Working

---

### 📋 Orders List

**File**: `resources/views/orders/index.blade.php`  
**Route**: `GET /orders`  
**Controller**: `OrderController@index`  
**Middleware**: `auth`  
**Features**:
- Order list dengan:
  - Order number (#)
  - Date
  - Total amount
  - Status badge
  - Link to detail
- Pagination (10 per page)
- Empty state jika belum ada order

**Status**: ✅ Exist & Working

---

### 📄 Order Detail

**File**: `resources/views/orders/show.blade.php`  
**Route**: `GET /orders/{id}`  
**Controller**: `OrderController@show`  
**Middleware**: `auth`  
**Features**:
- Order header (number, date, status, delivery date)
- Shipping info (address, tracking)
- Order items (products dengan qty & price)
- Payment info (method, subtotal, shipping, discount, total)
- Actions (reorder, review, download invoice)

**Status**: ✅ Exist & Working

---

### ❤️ Wishlist

**File**: `resources/views/wishlist/index.blade.php`  
**Route**: `GET /wishlist`  
**Controller**: `WishlistController@index`  
**Middleware**: `auth`  
**Features**:
- Wishlist items grid
- Product cards dengan:
  - Image, name, price, rating
  - View button
  - Add to cart button
  - Remove button
- Empty state
- Optional: sort, filter

**Status**: ✅ Exist & Working

---

### ⭐ Review & Rating

**Files**:
- `resources/views/reviews/create.blade.php` - Form buat review
- `resources/views/reviews/edit.blade.php` - Edit review
- Integrated in: `resources/views/products/show.blade.php`

**Routes**:
- `GET /orders/{orderId}/products/{productId}/review/create`
- `POST /orders/{orderId}/products/{productId}/review`
- `GET /reviews/{id}/edit`
- `PUT /reviews/{id}`

**Controller**: `ReviewController`  
**Middleware**: `auth`  
**Features**:
- Rating stars (1-5)
- Review text (textarea)
- Photo upload (max 3)
- Anonymous option
- Edit & delete existing review

**Status**: ✅ Integrated in product detail page

---

### 👤 User Profile

**File**: `resources/views/profile/edit.blade.php`  
**Route**: `GET/PUT /profile`  
**Controller**: `ProfileController`  
**Middleware**: `auth`  
**Partials**:
- `update-profile-information-form.blade.php`
- `update-password-form.blade.php`
- `delete-user-form.blade.php`

**Features**:
- Edit basic info (name, email, phone)
- Change password
- Delete account
- (Optional: addresses, preferences tabs)

**Status**: ✅ Exist & Working

---

### 🔐 Authentication Pages

**Files**:
- `resources/views/auth/login.blade.php`
- `resources/views/auth/register.blade.php`
- `resources/views/auth/forgot-password.blade.php`

**Routes**:
- `GET/POST /login`
- `GET/POST /register`
- `GET/POST /forgot-password`

**Features**:
- Login dengan email/password
- Register dengan email, nama, password
- Forgot password email
- Remember me option
- Link to register/login/forgot

**Status**: ✅ Provided by Breeze

---

### 🧩 Components

**Location**: `resources/views/components/`

**Available Components**:
- `product-card.blade.php` - Reusable product card
- `review-card.blade.php` - Review display (optional)
- `rating-stars.blade.php` - Star rating display (optional)
- `pagination.blade.php` - Custom pagination (optional)

**Status**: ⚠️ Can be created for better organization

---

### 📱 Layouts

**File**: `resources/views/layouts/app.blade.php`  
**Features**:
- Navbar dengan logo, search, cart, wishlist, user menu
- Mobile responsive (hamburger menu)
- CSS variables untuk styling
- Product grid CSS
- General styling
- Footer (included dalam layout)

**Status**: ✅ Exist & Comprehensive

---

## 🚀 How to Access Pages

### For Development
```
Homepage:        http://localhost:8000
Products:        http://localhost:8000/products
Product detail:  http://localhost:8000/product/laptop-gaming-asus
Cart:            http://localhost:8000/cart (need login)
Checkout:        http://localhost:8000/checkout (need login)
Orders:          http://localhost:8000/orders (need login)
Wishlist:        http://localhost:8000/wishlist (need login)
Profile:         http://localhost:8000/profile (need login)
```

### Test Flow
1. Start from `/` (homepage)
2. Click "Mulai Belanja" → `/products`
3. Click produk → `/product/{slug}`
4. Click "Tambah Keranjang" → redirects to `/cart`
5. Click "Lanjut ke Checkout" → `/checkout`
6. After order → `/orders`
7. Click order → `/orders/{id}`

---

## 📊 Summary

| Kategori | Status | Count |
|----------|--------|-------|
| Views | ✅ Complete | 15+ |
| Controllers | ✅ Complete | 6+ |
| Routes | ✅ Complete | 20+ |
| Components | ⚠️ Partial | 3+ |
| Responsive | ✅ Yes | All |
| Mobile | ✅ Yes | All |
| Dark Mode | ⚠️ Optional | - |

---

## ✨ Improvements Made

Recent updates (November 2024):
- ✅ Created `homepage.blade.php` dengan carousel & features
- ✅ Fixed `analytics.blade.php` (was empty)
- ✅ Created `QUICK_START.md` guide
- ✅ Created `E_COMMERCE_GUIDE.md` documentation
- ✅ Verified all product pages working

---

## 🔄 Next Steps (Optional)

- [ ] Create individual components in `components/`
- [ ] Add dark mode support
- [ ] Create category page layout
- [ ] Add search results page
- [ ] Add seller profile page
- [ ] Add comparison page (multiple products)
- [ ] Add live chat component
- [ ] Add notification center
- [ ] Create email templates

---

**Last Updated**: November 16, 2024  
**Version**: 1.0
