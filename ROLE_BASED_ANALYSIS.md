# 📊 Analisis Struktur Role-Based Access Control (RBAC)

## 🔍 Status Saat Ini

### Roles yang Ada
1. **Admin** - Pengelola sistem keseluruhan
2. **Seller** - Penjual produk
3. **User** - Pembeli/Customer

### Masalah yang Teridentifikasi

#### 1. **Filament Admin Panel - Fitur Duplikat**
```
✗ Admin dapat mengelola produk (DUPLIKAT dengan seller)
✗ Admin dapat membuat kategori (sebaiknya seller juga bisa jika needed)
✗ Admin dapat view orders (OK - tetapi perlu batasan konteks)
✗ Admin dapat view users (OK - ini adalah fitur admin)
✗ Admin dapat approve reviews (OK - ini adalah fitur admin)
✗ Admin dapat manage coupons (OK - ini adalah fitur admin)
✗ Admin dapat manage wishlists (TIDAK PERLU - user yang manage)
```

#### 2. **Dashboard View - Sama untuk Semua Role**
```
Current: resources/views/dashboard.blade.php (Umum untuk semua)
├── Menampilkan: Total Pesanan, Pesanan Selesai, Pesanan Dalam Proses, Wishlist
├── Problem: Seller tidak perlu cart/wishlist
└── Problem: Buyer tidak perlu product management options
```

#### 3. **Routes - Tidak Ada Role-Based Redirection**
```
routes/web.php:
├── GET /dashboard → Menampilkan view('dashboard') UMUM
├── Tidak ada redirection berdasarkan role
└── RouteServiceProvider::HOME = '/dashboard' (SAMA UNTUK SEMUA)
```

#### 4. **Filament Resources - Semua Accessible untuk Admin**
```
✓ ProductResource → Admin full access (SHOULD: admin hanya view/approve)
✓ CategoryResource → Admin full access (OK)
✓ OrderResource → Admin full access (OK dengan notes)
✓ UserResource → Admin full access (OK)
✓ CouponResource → Admin full access (OK)
✓ ReviewResource → Admin full access (OK)
✓ WishlistResource → Admin full access (SHOULD: delete)
```

#### 5. **Controllers - Tidak Ada Role Authorization**
```
ProductController:
├── index() → Public (OK)
├── show() → Public (OK)
└── getByCategory() → Public (OK)

OrderController:
├── All methods check auth() but NOT role
└── Problem: Seller tidak bisa melihat orders dari products mereka

ProfileController:
├── Tidak ada konteks seller untuk manage produk

CartController:
├── Hanya untuk buyers (OK - tidak ada masalah)
```

---

## 📋 Rencana Refactor (Bertahap)

### FASE 1: Filament Admin Panel (Core Role Separation)
**Status:** ❌ BELUM DIMULAI

#### 1.1 Admin Panel - Remove Duplikat Seller Features
**File: `app/Providers/Filament/AdminPanelProvider.php`**
- [ ] Restriksi ProductResource untuk ADMIN ONLY (tidak bisa create/edit)
- [ ] ProductResource untuk admin = View/Approve only
- [ ] Remove WishlistResource dari admin panel
- [ ] Keep: UserResource, OrderResource, CouponResource, ReviewResource (view only)
- [ ] Add: Reports, Analytics, System Logs, Settings

**New Resources Needed:**
- [ ] SellerManagementResource (untuk admin manage sellers)
- [ ] ReviewApprovalResource (untuk admin approve reviews)

#### 1.2 Authorization Checks
**File: `app/Policies/ProductPolicy.php` (CREATE if needed)**
- [ ] Admin: view all, cannot create/edit (hanya seller)
- [ ] Seller: create, view own, edit own, delete own
- [ ] User: view only

**File: `app/Policies/OrderPolicy.php` (CREATE if needed)**
- [ ] Admin: view all
- [ ] Seller: view orders for their products
- [ ] User: view own orders only

#### 1.3 Hide/Show Resources by Role
**File: `app/Filament/Resources/ProductResource.php`**
```php
// Tambahkan:
public static function canCreate(): bool {
    return auth()->user()?->isAdmin() === false; // Hanya seller bisa create
}

public static function canEdit(Model $record): bool {
    return auth()->user()?->id === $record->user_id;
}
```

---

### FASE 2: Seller Dashboard (Fitur Khusus Penjual)
**Status:** ❌ BELUM DIMULAI

#### 2.1 Seller Dashboard Page
**File: `resources/views/seller/dashboard.blade.php` (BARU)**
- [ ] Welcome card (Seller-specific)
- [ ] Stats: Total Produk, Total Penjualan, Total Revenue, Orders Menunggu
- [ ] Recent Sales (Orders untuk produk penjual)
- [ ] Top Products (Produk terlaris)
- [ ] Sales Analytics (Chart)

#### 2.2 Seller Product Management
**File: `app/Http/Controllers/Seller/ProductController.php` (BARU)**
- [ ] GET `/seller/products` - List produk penjual
- [ ] GET `/seller/products/create` - Form tambah produk
- [ ] POST `/seller/products` - Simpan produk baru
- [ ] GET `/seller/products/{id}/edit` - Form edit
- [ ] PATCH `/seller/products/{id}` - Update produk
- [ ] DELETE `/seller/products/{id}` - Delete produk
- [ ] GET `/seller/products/{id}/analytics` - Analytics per produk

#### 2.3 Seller Sales Management
**File: `app/Http/Controllers/Seller/SalesController.php` (BARU)**
- [ ] GET `/seller/sales` - List orders dari customer
- [ ] GET `/seller/sales/{orderId}` - Detail order
- [ ] PATCH `/seller/sales/{orderId}/status` - Update status
- [ ] GET `/seller/sales/analytics` - Sales analytics

#### 2.4 Seller Profile Management
**Update: `app/Http/Controllers/ProfileController.php`**
- [ ] Seller shop name/description
- [ ] Seller verification status
- [ ] Seller rating/reviews
- [ ] Seller shipping address

---

### FASE 3: User/Buyer Dashboard (Fitur Khusus Pembeli)
**Status:** ❌ BELUM DIMULAI

#### 3.1 Buyer Dashboard Page
**File: `resources/views/buyer/dashboard.blade.php` (BARU)**
- [ ] Welcome card (Buyer-specific)
- [ ] Stats: Cart Count, Wishlist Count, Recent Orders, Pending Orders
- [ ] Recent Orders (Card format, tidak table)
- [ ] Wishlist Quick View
- [ ] Continue Shopping (Recent products viewed)

#### 3.2 Update Routes
**File: `routes/web.php`**
- [ ] Keep existing buyer routes (cart, checkout, orders, wishlist, product)
- [ ] Add role-based dashboard redirect

---

### FASE 4: Authentication & Routing (Middleware)
**Status:** ❌ BELUM DIMULAI

#### 4.1 Create Role Middleware
**File: `app/Http/Middleware/CheckSellerRole.php` (BARU)**
```php
public function handle(Request $request, Closure $next) {
    if (!auth()->check() || !auth()->user()->isSeller()) {
        return redirect('/');
    }
    return $next($request);
}
```

**File: `app/Http/Middleware/CheckUserRole.php` (BARU)**
```php
public function handle(Request $request, Closure $next) {
    if (!auth()->check() || auth()->user()->isSeller()) {
        return redirect('/');
    }
    return $next($request);
}
```

#### 4.2 Update Routes
**File: `routes/web.php`**
```php
// Buyer Routes
Route::middleware(['auth', 'buyer'])->group(function () {
    // cart, checkout, orders, wishlist, reviews
});

// Seller Routes
Route::middleware(['auth', 'seller'])->group(function () {
    // products, sales, analytics
});

// Both Seller & Buyer
Route::middleware('auth')->group(function () {
    // dashboard (role-based redirect)
    // profile
});
```

#### 4.3 Update Authenticate Middleware
**File: `app/Http/Middleware/Authenticate.php`**
```php
// Redirect ke role-based dashboard, bukan fixed route
```

---

### FASE 5: Filament Admin Authorization
**Status:** ❌ BELUM DIMULAI

#### 5.1 Add Authorization to Resources
**Files:** `app/Filament/Resources/*.php`
- [ ] ProductResource: canViewAny, canCreate, canEdit, canDelete hanya admin
- [ ] OrderResource: canViewAny semua, canCreate/Edit hanya admin
- [ ] UserResource: canViewAny hanya admin
- [ ] CouponResource: canViewAny hanya admin
- [ ] ReviewResource: canViewAny hanya admin

#### 5.2 Update AdminPanelProvider
**File: `app/Providers/Filament/AdminPanelProvider.php`**
```php
// Tambahkan middleware check: hanya role='admin'
->authMiddleware([
    Authenticate::class,
    CheckAdminRole::class, // BARU
])
```

---

## 📁 File Structure Target

```
resources/views/
├── layouts/
│   ├── app.blade.php           (Shared navbar)
│   ├── guest.blade.php         (Auth layout)
│   └── seller/                 (BARU)
│       └── layout.blade.php
├── dashboard.blade.php         (Old - akan dihapus)
├── seller/                     (BARU)
│   ├── dashboard.blade.php
│   ├── products/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   └── sales/
│       ├── index.blade.php
│       └── show.blade.php
├── buyer/                      (BARU - rename dari sekarang)
│   ├── dashboard.blade.php
│   └── (tetap cart, checkout, orders, wishlist, products)
└── ...

app/Http/Controllers/
├── Auth/                       (Existing)
├── Seller/                     (BARU)
│   ├── ProductController.php
│   └── SalesController.php
├── Buyer/                      (BARU - refactor existing)
│   ├── CartController.php
│   ├── CheckoutController.php
│   ├── OrderController.php
│   ├── WishlistController.php
│   └── ProductController.php
└── ...

app/Http/Middleware/
├── CheckAdminRole.php          (BARU)
├── CheckSellerRole.php         (BARU)
├── CheckBuyerRole.php          (BARU)
└── ...

app/Filament/
├── Resources/
│   ├── ProductResource.php     (Modify - admin view only)
│   ├── OrderResource.php       (Modify - admin view only)
│   ├── ReviewApprovalResource.php (BARU - admin approve reviews)
│   └── ...
└── Pages/
    ├── Analytics.php           (Keep - admin only)
    ├── Dashboard.php           (Modify - admin only)
    └── ...
```

---

## ✅ Checklist Validation

### Pre-Refactor Validation
- [ ] Backup database sebelum refactor
- [ ] Review semua Filament Resources
- [ ] Review semua Controllers
- [ ] Review semua Routes
- [ ] Test setiap role di development

### Post-Refactor Validation
- [ ] Admin hanya bisa akses `/admin`
- [ ] Seller hanya bisa akses `/seller`
- [ ] Buyer hanya bisa akses buyer routes
- [ ] Seller tidak bisa create product di admin panel
- [ ] Admin tidak bisa buat orders/cart
- [ ] Buyer tidak bisa akses seller routes
- [ ] Dashboard redirect sesuai role
- [ ] Filament resources hidden untuk unauthorized roles
- [ ] All policies implemented
- [ ] Error handling untuk unauthorized access

---

## 📌 Catatan Penting

1. **Admin vs Seller**: Admin adalah system administrator (Filament), Seller adalah content creator
2. **User vs Buyer**: User dalam table adalah generic, Buyer adalah user dengan role='user'
3. **Authorization**: Gunakan Policies untuk fine-grained control
4. **Filament**: Gunakan canViewAny, canCreate, canEdit, canDelete di Resources
5. **Routes**: Middleware untuk route grouping, Policies untuk action-level
6. **Migration**: User existing tetap role='user', buat create-seller command untuk testing

---

## 🎯 Success Criteria

- ✅ Admin tidak bisa membuat/edit produk di Filament (hanya view)
- ✅ Seller punya dashboard dedicated untuk mengelola produk
- ✅ Seller punya akses ke sales/orders dari produk mereka
- ✅ Buyer hanya bisa cart, checkout, wishlist, orders
- ✅ Buyer tidak bisa akses seller features
- ✅ Routing otomatis redirect berdasarkan role
- ✅ Filament hanya accessible untuk admin
- ✅ Seller panel hanya accessible untuk seller
- ✅ Tidak ada fitur duplikat antara role

