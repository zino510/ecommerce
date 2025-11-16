# 🔍 Quick Reference - E-Commerce Developer Guide

**Bookmark this file untuk akses cepat!**

---

## 📍 URLs Penting

### User Pages
```
Home              http://localhost:8000/
Products          http://localhost:8000/products
Product Detail    http://localhost:8000/product/[slug]
Cart              http://localhost:8000/cart (auth)
Checkout          http://localhost:8000/checkout (auth)
Orders            http://localhost:8000/orders (auth)
Wishlist          http://localhost:8000/wishlist (auth)
Profile           http://localhost:8000/profile (auth)
Login             http://localhost:8000/login
Register          http://localhost:8000/register
```

### Admin Pages
```
Admin Home        http://localhost:8000/admin
Products          http://localhost:8000/admin/resources/products
Orders            http://localhost:8000/admin/resources/orders
Categories        http://localhost:8000/admin/resources/categories
Users             http://localhost:8000/admin/resources/users
Coupons           http://localhost:8000/admin/resources/coupons
Reviews           http://localhost:8000/admin/resources/reviews
Wishlists         http://localhost:8000/admin/resources/wishlists
Analytics         http://localhost:8000/admin/analytics
Dashboard         http://localhost:8000/admin (default)
```

---

## 🔐 Test Credentials

### User Account
```
Email:    user@example.com
Password: password
Role:     Customer
```

### Admin Account
```
Email:    admin@example.com
Password: password
Role:     Administrator
```

### Create New Account
```
Go to: /register
Fill form & register
```

---

## 📁 File Locations

### Controllers
```
app/Http/Controllers/
├── ProductController.php
├── CartController.php
├── CheckoutController.php
├── OrderController.php
├── WishlistController.php
├── ReviewController.php
└── ProfileController.php
```

### Models
```
app/Models/
├── User.php
├── Product.php
├── Category.php
├── Order.php
├── Cart.php
├── CartItem.php
├── Review.php
├── Wishlist.php
├── WishlistItem.php
├── Coupon.php
├── Payment.php
├── Transaction.php
├── Log.php
└── Address.php
```

### Views
```
resources/views/
├── homepage.blade.php
├── products/
│   ├── index.blade.php
│   └── show.blade.php
├── cart/index.blade.php
├── checkout/index.blade.php
├── orders/
│   ├── index.blade.php
│   └── show.blade.php
├── wishlist/index.blade.php
├── reviews/
├── profile/
└── auth/
```

### Routes
```
routes/web.php       - User routes
routes/api.php       - API routes (optional)
routes/auth.php      - Auth routes
```

---

## 🚀 Commands Guna

### Database
```bash
php artisan migrate              # Run migrations
php artisan migrate:fresh --seed # Reset & seed
php artisan db:seed              # Seed only
php artisan tinker              # Interactive shell
```

### Cache & Views
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
php artisan route:clear
php artisan optimize:clear
```

### Assets
```bash
npm run dev      # Development
npm run build    # Production
npm run watch    # Watch mode
```

### Testing
```bash
php artisan test
php artisan test --filter=test_name
```

---

## 🎨 Key Components

### Navbar
- Logo/brand
- Search bar
- Category menu
- Cart icon (badge counter)
- Wishlist icon (badge counter)
- User menu (login/profile)
- Mobile hamburger menu

### Product Card
- Image
- Name (2-line truncate)
- Rating & review count
- Price (formatted Rp)
- Stock status
- Hover effects

### Order Summary
- Item list
- Subtotal
- Discount
- Shipping
- Total
- Action buttons

---

## 🔄 Data Flow

```
User
  ↓
Homepage
  ↓
Product List (filter/sort)
  ↓
Product Detail
  ↓
Add to Cart / Wishlist
  ↓
Cart Page
  ↓
Checkout (3 steps)
  ↓
Order Confirmation
  ↓
Order History
  ↓
Order Detail
  ↓
Review Product (if delivered)
  ↓
Profile Management
```

---

## 📊 Database Tables

```
users               - User accounts
products            - Product catalog
categories          - Product categories
product_images      - Product photos
cart_items          - Cart items
orders              - Customer orders
order_items         - Order details
wishlists           - Wishlist collections
wishlist_items      - Wishlist items
reviews             - Product reviews
coupons             - Discount codes
payments            - Payment records
transactions        - Transaction logs
addresses           - User addresses
logs                - System logs
```

---

## 🔧 Common Tasks

### Add New Product
```
1. Login to admin: /admin
2. Click "Products"
3. Click "Create" button
4. Fill form (name, price, category, images, stock)
5. Click "Create"
```

### Create Discount Coupon
```
1. Admin > Coupons
2. Click "Create"
3. Fill code, discount type, amount
4. Set expiry date
5. Click "Create"
```

### Change Order Status
```
1. Admin > Orders
2. Click order
3. Update status dropdown
4. Save changes
```

### View Analytics
```
1. Admin > Analytics
2. View charts & metrics
3. Export reports (optional)
```

---

## 🐛 Debugging Tips

### Page shows error
```bash
php artisan cache:clear
php artisan view:clear
```

### Database error
```bash
php artisan migrate:fresh --seed
```

### Assets not loading
```bash
npm install
npm run dev
```

### Authentication not working
```bash
php artisan tinker
User::create([...])
```

---

## 🔐 Security Checklist

- ✅ CSRF tokens in forms (@csrf)
- ✅ Input validation
- ✅ Password hashing (bcrypt)
- ✅ SQL injection prevention (Eloquent)
- ✅ XSS protection (Blade escaping)
- ✅ Authentication middleware
- ✅ Authorization policies
- ✅ Rate limiting (optional)

---

## ⚡ Performance Tips

### Optimize Queries
```php
// Good - Eager loading
Product::with('category', 'images')->get();

// Bad - N+1 query problem
Product::all(); // then access $product->category in loop
```

### Cache Results
```php
Cache::remember('products', 60, function() {
    return Product::all();
});
```

### Image Optimization
- Use WebP format
- Lazy load images
- Compress images
- Use CDN for static assets

---

## 📝 Common Controller Methods

### ProductController
```php
index()              // List products
show($slug)          // Product detail
getByCategory($id)   // Products by category
search()             // Search products
```

### CartController
```php
index()              // View cart
add($productId)      // Add to cart
update($itemId)      // Update quantity
remove($itemId)      // Remove from cart
clear()              // Empty cart
```

### OrderController
```php
index()              // Order list
show($id)            // Order detail
reorder($id)         // Reorder
invoice($id)         // Download invoice
```

---

## 🎯 Useful Blade Directives

```blade
{{-- Variables --}}
{{ $variable }}
{{ $variable ?? 'default' }}

{{-- Conditionals --}}
@if ($condition)
@elseif ($other)
@else
@endif

{{-- Loops --}}
@foreach ($items as $item)
    {{ $item->name }}
@endforeach

{{-- Auth --}}
@auth
    Logged in: {{ auth()->user()->name }}
@endauth

@guest
    Please login
@endguest

{{-- Includes --}}
@include('components.navbar')
@include('products.card', ['product' => $item])

{{-- Sections --}}
@section('content')
    Content here
@endsection

{{-- CSRF --}}
@csrf

{{-- Form Method --}}
@method('PUT')
```

---

## 🌐 API Endpoints (If Needed)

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

## 📚 Documentation Files

| File | Purpose |
|------|---------|
| README.md | Project overview |
| QUICK_START.md | Setup in 5 minutes |
| E_COMMERCE_GUIDE.md | Complete documentation |
| VIEW_STRUCTURE.md | File structure guide |
| SETUP.md | Deployment guide |
| PROJECT_SUMMARY.md | Project summary |
| REFERENCE.md | This file |

---

## 🎓 Learning Checklist

- [ ] Read QUICK_START.md
- [ ] Setup project locally
- [ ] Test user flow (browse → cart → checkout)
- [ ] Test admin panel
- [ ] Modify homepage (add your content)
- [ ] Add new product
- [ ] Create coupon
- [ ] Place test order
- [ ] Read E_COMMERCE_GUIDE.md
- [ ] Explore codebase

---

## 💡 Pro Tips

1. **Always use `@csrf`** in forms
2. **Use Eloquent relationships** instead of manual joins
3. **Enable query logging** during development
4. **Test responsive design** on mobile
5. **Use browser DevTools** for debugging
6. **Keep code DRY** (Don't Repeat Yourself)
7. **Write clean comments**
8. **Use meaningful variable names**
9. **Organize imports alphabetically**
10. **Test your code** before deploying

---

## 🚀 Deployment Checklist

- [ ] Set APP_DEBUG=false
- [ ] Set APP_ENV=production
- [ ] Run php artisan optimize
- [ ] Compile assets (npm run build)
- [ ] Setup SSL certificate
- [ ] Configure database
- [ ] Setup email service
- [ ] Setup payment gateway
- [ ] Configure CDN
- [ ] Setup backups
- [ ] Setup monitoring
- [ ] Test all features

---

## 📞 Quick Help

**Problem: Blade syntax error**  
→ Check syntax, use proper braces {{ }}

**Problem: Database connection error**  
→ Check .env file, DB credentials

**Problem: Assets not loading**  
→ Run `npm run dev`, check public folder

**Problem: Form not submitting**  
→ Check @csrf, method attribute

**Problem: Auth not working**  
→ Check middleware, user roles

---

**Save this file and refer to it frequently!** 📌

Last Updated: November 16, 2024
