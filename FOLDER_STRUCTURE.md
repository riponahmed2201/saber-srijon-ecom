# Laravel Views Folder Structure

## Overview
This document outlines the folder structure for the Laravel application, organized to support both frontend (web) and backend (admin) interfaces.

## Folder Structure

```
resources/views/
├── web/                           # Frontend (Customer-facing)
│   ├── layouts/
│   │   └── app.blade.php          # Main web layout template
│   ├── pages/
│   │   ├── welcome.blade.php      # Homepage
│   │   ├── shop.blade.php         # Shop/Products listing
│   │   ├── product-detail.blade.php  # Single product details
│   │   ├── cart.blade.php         # Shopping cart
│   │   ├── checkout.blade.php     # Checkout page
│   │   ├── blog.blade.php         # Blog listing
│   │   ├── blog-detail.blade.php  # Single blog post
│   │   ├── contact.blade.php      # Contact page
│   │   └── ...                    # Other pages
│   └── components/
│       ├── header.blade.php       # Header component
│       ├── footer.blade.php       # Footer component
│       ├── product-card.blade.php # Product card component
│       └── ...                    # Other reusable components
│
├── admin/                         # Backend (Admin Panel)
│   ├── layouts/
│   │   └── app.blade.php          # Admin dashboard layout
│   ├── pages/
│   │   ├── dashboard.blade.php    # Admin dashboard
│   │   ├── products/
│   │   │   ├── index.blade.php    # Products listing
│   │   │   ├── create.blade.php   # Create product
│   │   │   ├── edit.blade.php     # Edit product
│   │   │   └── show.blade.php     # View product details
│   │   ├── categories/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── orders/
│   │   │   ├── index.blade.php
│   │   │   ├── show.blade.php
│   │   │   └── edit.blade.php
│   │   ├── users/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   └── settings/
│   │       └── index.blade.php
│   └── components/
│       ├── sidebar.blade.php      # Admin sidebar
│       ├── header.blade.php       # Admin header
│       ├── table-list.blade.php   # Reusable table
│       └── ...                    # Other components
│
├── layouts/                       # (Legacy - Can be removed)
├── welcome.blade.php              # (Legacy - Can be removed)
└── auth/                          # Authentication views (Laravel default)
    ├── login.blade.php
    ├── register.blade.php
    └── ...
```

## Usage

### Web Frontend
```php
// Route for web pages
Route::get('/', function () {
    return view('web.pages.welcome');
});

// Extends layout
@extends('web.layouts.app')

// Uses components
@include('web.components.product-card')
```

### Admin Backend
```php
// Route for admin pages
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.pages.dashboard');
    });
    
    Route::resource('products', ProductController::class);
});

// Extends layout
@extends('admin.layouts.app')

// Uses admin components
@include('admin.components.sidebar')
```

## Naming Conventions

1. **Layouts**: `*.blade.php` format, stored in `layouts/` folder
2. **Pages**: Named after their route (e.g., `welcome.blade.php`, `shop.blade.php`)
3. **Components**: Descriptive names (e.g., `product-card.blade.php`, `header.blade.php`)
4. **Folders**: Use kebab-case for folder names (e.g., `web-admin`, `product-details`)

## Asset References

### Web Frontend
- CSS: `public/assets/web/css/`
- JS: `public/assets/web/js/`
- Images: `public/assets/web/img/`

### Admin Backend
- CSS: `public/assets/admin/css/`
- JS: `public/assets/admin/js/`
- Images: `public/assets/admin/img/`

## Next Steps

1. Create remaining page templates (shop, blog, product-detail, etc.)
2. Develop admin CRUD pages for products, categories, orders, users
3. Create reusable blade components
4. Set up routes in `routes/web.php` and `routes/admin.php`
5. Link CSS and JS assets from `public/assets/` folders

## Tips

- Use `@include()` for including components
- Use `@extends()` for using layouts
- Use `@section()` for defining content sections
- Use `@yield()` in layouts to define replaceable sections
- Use Blade templating variables: `{{ $variable }}` for escaped output, `{!! $html !!}` for unescaped
