# 📸 Visual Reference Guide - UI/UX Improvements

## Login Page Visual Structure

```
┌─────────────────────────────────────────┐
│                                         │
│     [Gradient Blue Background]          │
│                                         │
│     ┌─────────────────────────────┐    │
│     │    E-Shop Header (White)    │    │
│     │  \"Masuk ke akun Anda...\"   │    │
│     ├─────────────────────────────┤    │
│     │ Email:  [____________]      │    │
│     │ Pass:   [____________]      │    │
│     │ [✓] Ingat saya              │    │
│     │ [Lupa password?]  [Masuk]   │    │
│     ├─────────────────────────────┤    │
│     │ Belum punya akun?           │    │
│     │     [Daftar di sini]        │    │
│     └─────────────────────────────┘    │
│                                         │
└─────────────────────────────────────────┘
```

---

## Dashboard Visual Structure

```
┌──────────────────────────────────────────────────────────────────┐
│ DASHBOARD                                                        │
│                                                                  │
│ 👋 Selamat Datang, John Doe!        [👤 John Doe]              │
│                                      john@email.com             │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│ ┌──────────────┐ ┌──────────────┐ ┌──────────────┐ ┌──────────┐ │
│ │ 📦 PESANAN   │ │ ✅ SELESAI   │ │ ⏳ PENDING   │ │ ❤️ WISH  │ │
│ │    12       │ │     8       │ │     4       │ │   5    │ │
│ └──────────────┘ └──────────────┘ └──────────────┘ └──────────┘ │
│                                                                  │
├──────────────────────────────────────┬──────────────────────────┤
│                                      │                          │
│ 📦 PESANAN TERBARU   [Lihat Semua]  │ ⚡ MENU CEPAT           │
│                                      │ ┌──────────────────────┐ │
│ Order #1201 | 15 Nov 2024            │ │ [Belanja] [Wishlist] │ │
│ Rp 250.000 | [Completed] ────────    │ │ [Keranjang] [Profil] │ │
│                                      │ └──────────────────────┘ │
│ Order #1200 | 14 Nov 2024            │                          │
│ Rp 150.000 | [Processing] ────────   │ 👤 AKUN                │
│                                      │ • Pengaturan Profil    │
│ Order #1199 | 12 Nov 2024            │ • Riwayat Pesanan      │
│ Rp 320.000 | [Shipped] ────────      │ • Wishlist             │
│                                      │ • Logout               │
│ (Belum ada pesanan untuk user baru)  │                          │
│                                      │                          │
└──────────────────────────────────────┴──────────────────────────┘
```

---

## Navigation Bar - Dropdown Menu

```
┌─────────────────────────────────────────────────────────────────┐
│ 🏪 E-Shop  │ Beranda │ Produk │ ❤️ Wishlist │ 🛒 Keranjang[5] │
│            │                                    [👤 John ▼]     │
└─────────────────────────────────────────────────────────────────┘
                                              ┌────────────────────┐
                                              │ 🎯 Dashboard       │
                                              │ 👤 Profil          │
                                              │ 📦 Riwayat Pesanan │
                                              │ ─────────────────  │
                                              │ 🚪 Logout          │
                                              └────────────────────┘
```

---

## Profile Page Layout

```
┌──────────────────────────────────────────────────────────────────┐
│                   PROFILE HEADER                                 │
│ ┌────┐ John Doe                        [12 Pesanan] [5 Wishlist]│
│ │ J  │ john@email.com                       [8 Review]          │
│ └────┘ +62 812345678                                            │
│        Jakarta, DKI Jakarta                                      │
└──────────────────────────────────────────────────────────────────┘
│                                                                  │
├─ SIDEBAR ─────────────┬─ MAIN CONTENT ────────────────────────┤
│                       │                                        │
│ ✓ Informasi Profil    │ Informasi Profil                      │
│   Alamat              │ Nama:      [John Doe]                 │
│   Ganti Password      │ Email:     [john@email.com]           │
│   Pengaturan          │ Telepon:   [+62812345678]             │
│   Hapus Akun          │ Bio:       [Input field]              │
│                       │                                        │
│                       │ [Simpan Perubahan]                    │
│                       │                                        │
└───────────────────────┴────────────────────────────────────────┘
```

---

## Logout Confirmation - Alert 1

```
      ⚠️  KONFIRMASI LOGOUT
   
   Apakah Anda yakin ingin keluar
   dari akun?
   
   [Batal] [Ya, Logout]
```

---

## Logout Confirmation - Alert 2

```
      ✅  LOGOUT BERHASIL!
   
   Anda telah keluar dari akun.
   Terima kasih!
   
   (Auto-closes after 1.5 seconds)
   → Redirects to login page
```

---

## Color Palette Reference

```
┌────────────────────────────────────────────┐
│ Primary Blue                               │
│ #2563eb                                    │
│ ████████████████████                       │
└────────────────────────────────────────────┘

┌────────────────────────────────────────────┐
│ Primary Dark Blue                          │
│ #1e40af                                    │
│ ████████████████████                       │
└────────────────────────────────────────────┘

┌────────────────────────────────────────────┐
│ Secondary Orange                           │
│ #f97316                                    │
│ ████████████████████                       │
└────────────────────────────────────────────┘

┌────────────────────────────────────────────┐
│ Success Green                              │
│ #22c55e                                    │
│ ████████████████████                       │
└────────────────────────────────────────────┘

┌────────────────────────────────────────────┐
│ Error Red                                  │
│ #ef4444                                    │
│ ████████████████████                       │
└────────────────────────────────────────────┘

┌────────────────────────────────────────────┐
│ Gray 50 (Lightest)                        │
│ #f9fafb                                    │
│ ████████████████████                       │
└────────────────────────────────────────────┘

┌────────────────────────────────────────────┐
│ Gray 900 (Darkest)                        │
│ #111827                                    │
│ ████████████████████                       │
└────────────────────────────────────────────┘
```

---

## Typography Hierarchy

```
Heading 1 (32px, 800)
━━━━━━━━━━━━━━━━━━━━━

Heading 2 (28px, 700)
────────────────────

Heading 3 (20px, 700)
─ ─ ─ ─ ─ ─ ─ ─ ─ ─

Body Text (14px, 500)
Regular paragraph text for main content

Small Text (12px, 400)
Smaller text for secondary information
```

---

## Responsive Breakpoints

```
Mobile (320px - 767px)
┌────────────────┐
│ Single Column  │
│ Stack Vertical │
│ Full Width     │
└────────────────┘

Tablet (768px - 1023px)
┌──────────┬──────────┐
│ Col 1    │ Col 2    │
│ Half     │ Half     │
└──────────┴──────────┘

Desktop (1024px - 1439px)
┌────────┬────────┬────────┐
│ Col 1  │ Col 2  │ Col 3  │
│ Third  │ Third  │ Third  │
└────────┴────────┴────────┘

Large (1440px+)
┌──────┬──────┬──────┬──────┐
│ Col1 │ Col2 │ Col3 │ Col4 │
│ 1/4  │ 1/4  │ 1/4  │ 1/4  │
└──────┴──────┴──────┴──────┘
```

---

## Component Examples

### Button States

```
Normal:     [  Simpan Perubahan  ]
Hover:      [  Simpan Perubahan  ] ← Darker blue
Active:     [  Simpan Perubahan  ] ← Pressed down
Disabled:   [  Simpan Perubahan  ] ← Grayed out
```

### Form Input States

```
Normal:     [____________]
Focus:      [____________] ← Blue border + shadow
Error:      [____________] ← Red border
Filled:     [Input Value]
```

### Status Badges

```
Pending:    [PENDING] ← Yellow background
Processing: [PROCESSING] ← Blue background
Shipped:    [SHIPPED] ← Green background
Completed:  [COMPLETED] ← Green background
```

### Card Styling

```
┌──────────────────────────────────┐
│ Card Title                       │
│ ────────────────────────────────│
│                                  │
│ Card content goes here           │
│ • Bullet point 1                │
│ • Bullet point 2                │
│                                  │
└──────────────────────────────────┘
```

---

## Icons Used (Font Awesome)

### Navigation Icons
- `fa-store` - Store/Shop
- `fa-home` - Home/Dashboard
- `fa-shopping-bag` - Shopping
- `fa-heart` - Wishlist
- `fa-shopping-cart` - Cart
- `fa-user-circle` - User Profile
- `fa-sign-out-alt` - Logout
- `fa-sign-in-alt` - Login

### UI Icons
- `fa-envelope` - Email
- `fa-lock` - Password
- `fa-check-circle` - Success
- `fa-exclamation-circle` - Error/Warning
- `fa-times-circle` - Error
- `fa-chevron-down` - Dropdown
- `fa-phone` - Phone
- `fa-map-marker-alt` - Location

### Section Icons
- `fa-tachometer-alt` - Dashboard
- `fa-user-cog` - Settings
- `fa-history` - Order History
- `fa-trash-alt` - Delete
- `fa-cog` - Preferences
- `fa-box` - Orders
- `fa-bookmark` - Wishlist
- `fa-save` - Save

---

## Animation Effects

### Fade In
```
Duration: 0.2s
Easing: ease-out
Effect: Opacity 0 → 1
```

### Slide Down
```
Duration: 0.2s
Easing: ease-out
Effect: TranslateY(-10px) → 0
```

### Hover Scale
```
Duration: 0.3s
Easing: ease-out
Effect: Scale 1 → 1.02
```

### Smooth Transition
```
Duration: 0.3s
Easing: ease
Effect: Color change
```

---

## Spacing System

```
4px   - Extra small gaps
8px   - Small margins
12px  - Medium gaps
16px  - Default padding
20px  - Large padding
24px  - Extra large margins
30px  - Section spacing
40px  - Major section spacing
```

---

## Shadow System

```
Small:  0 2px 8px rgba(0,0,0,0.08)
Medium: 0 4px 12px rgba(0,0,0,0.1)
Large:  0 12px 24px rgba(0,0,0,0.15)
XL:     0 20px 60px rgba(0,0,0,0.3)
```

---

## Grid Layout Examples

### 4-Column Stats Grid
```
┌──────────┬──────────┬──────────┬──────────┐
│   Stat   │   Stat   │   Stat   │   Stat   │
└──────────┴──────────┴──────────┴──────────┘
```

### 2-Column Layout (Desktop)
```
┌────────────────────┬──────────────────┐
│   Main Content     │    Sidebar       │
│    (2/3 width)     │   (1/3 width)    │
└────────────────────┴──────────────────┘
```

### Single Column Layout (Mobile)
```
┌─────────────────────┐
│    Main Content     │
├─────────────────────┤
│     Sidebar         │
└─────────────────────┘
```

---

## File Structure

```
resources/
├── views/
│   ├── auth/
│   │   └── login.blade.php ✨ (REDESIGNED)
│   ├── layouts/
│   │   └── app.blade.php ✨ (IMPROVED NAVBAR)
│   ├── dashboard.blade.php ✨ (REDESIGNED)
│   └── profile/
│       └── edit.blade.php ✨ (REDESIGNED)
│
database/
└── migrations/
    └── 2024_11_16_000001_*.php ✨ (NEW SCHEMA)
```

---

## CSS Variables Used

```css
:root {
    --color-primary: #2563eb;
    --color-primary-dark: #1e40af;
    --color-secondary: #f97316;
    --color-green: #22c55e;
    --color-red: #ef4444;
    --color-gray-50: #f9fafb;
    --color-gray-100: #f3f4f6;
    --color-gray-200: #e5e7eb;
    --color-gray-700: #374151;
    --color-gray-900: #111827;
}
```

---

## Key Visual Principles

1. **Consistency** - Same colors, spacing, fonts throughout
2. **Hierarchy** - Clear distinction between headings, body, labels
3. **Contrast** - Good color contrast for readability
4. **Whitespace** - Adequate spacing for clarity
5. **Alignment** - Grid-based, aligned elements
6. **Responsiveness** - Adapts to all screen sizes
7. **Feedback** - Clear user feedback on interactions
8. **Accessibility** - Color-blind friendly, readable text

---

**Visual Design Complete ✅**

All pages follow this visual system consistently for a professional, cohesive appearance.
