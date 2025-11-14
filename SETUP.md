# Setup Guide - Ecommerce Platform

Panduan setup lengkap untuk development dan production.

## Development Setup

### Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js & npm
- MySQL 8.0 or higher

### Installation Steps

1. **Clone repository**
   ```bash
   git clone <your-repo-url>
   cd ecommerce
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database** in `.env`
   ```env
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=ecommerce
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed database (optional)**
   ```bash
   php artisan db:seed
   ```

8. **Build assets**
   ```bash
   npm run dev
   ```

9. **Start development server**
   ```bash
   php artisan serve
   ```

Access at `http://localhost:8000`

---

## Admin Panel Access

**URL:** `http://localhost:8000/admin`

**Default credentials:** (from seeders)
- Email: `admin@example.com`
- Password: `password`

---

## Production Deployment

### 1. Environment Setup
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

### 2. Optimize for production
```bash
composer install --optimize-autoloader --no-dev
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. Database migration
```bash
php artisan migrate --force
```

### 4. Storage & permissions
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## Database Schema

**Core tables:**
- users
- products
- categories
- product_images
- orders
- order_items
- payments
- reviews
- wishlists
- wishlist_items
- coupons
- cart_items
- addresses

---

## Key Features

✅ User authentication & authorization  
✅ Product management with images  
✅ Shopping cart & checkout  
✅ Order management & tracking  
✅ Payment integration  
✅ Product reviews & ratings  
✅ Wishlist functionality  
✅ Admin panel (Filament)  
✅ Analytics & reports  
✅ Inventory management  

---

## Troubleshooting

### Database connection error
- Verify database host, username, password in `.env`
- Ensure MySQL is running
- Check database exists

### Permission denied errors
```bash
chmod -R 755 storage bootstrap/cache
```

### Blade caching issues
```bash
php artisan view:clear
php artisan cache:clear
```

### Node modules issues
```bash
rm -rf node_modules package-lock.json
npm install
npm run build
```

---

## Development Commands

```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Fresh database
php artisan migrate:fresh --seed

# Build frontend assets
npm run build

# Watch frontend assets
npm run dev

# Run tests
php artisan test

# Clear all caches
php artisan cache:clear && php artisan view:clear && php artisan route:clear

# Generate sitemap (if installed)
php artisan sitemap:generate
```

---

## Support

For issues and questions:
1. Check Laravel documentation
2. Check Filament documentation
3. Open an issue on GitHub
4. Contact support

---

**Last updated:** 2024
