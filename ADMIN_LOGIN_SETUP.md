# Admin Login System Setup Guide

## Overview
This document explains how to set up and use the Admin Login System for the Saber Srijon application.

## Files Created

### Authentication Files
1. **app/Http/Controllers/Admin/AuthController.php**
   - Handles admin login logic
   - Validates credentials and checks admin role
   - Manages logout functionality

2. **app/Http/Middleware/IsAdmin.php**
   - Middleware to protect admin routes
   - Checks if user is authenticated and has admin role
   - Redirects unauthorized users

3. **resources/views/admin/auth/login.blade.php**
   - Beautiful admin login page
   - Two-column layout (logo/info on left, form on right)
   - Responsive design with error handling

### Database Files
1. **database/migrations/0001_01_01_000000_create_users_table.php**
   - Added `is_admin` boolean column
   - Default value: false (regular user)

2. **database/seeders/AdminSeeder.php**
   - Creates default admin users for testing
   - Admin credentials:
     - Email: `admin@saber-srijon.com`
     - Password: `password`

3. **database/seeders/DatabaseSeeder.php**
   - Updated to call AdminSeeder

### Model Files
1. **app/Models/User.php**
   - Added `is_admin` to fillable attributes

### Configuration Files
1. **bootstrap/app.php**
   - Registered `IsAdmin` middleware alias as `is_admin`

2. **routes/web.php**
   - Added admin routes group with prefix `/admin`
   - Public routes: login form and store
   - Protected routes: dashboard and logout

## Setup Instructions

### 1. Run Database Migrations
```bash
php artisan migrate
```

### 2. Seed Admin Users
```bash
php artisan db:seed
```

This creates:
- **Admin User**: admin@saber-srijon.com / password
- **Test Admin**: test@saber-srijon.com / password
- **Regular User**: user@example.com / password

### 3. Test Admin Login
Visit: `http://localhost/admin/login`

Use credentials:
- Email: `admin@saber-srijon.com`
- Password: `password`

## Routes

### Public Routes (No Authentication)
- `GET /admin/login` - Show login form (route: `admin.login`)
- `POST /admin/login` - Process login (route: `admin.login.store`)

### Protected Routes (Require Authentication + Admin Role)
- `GET /admin/dashboard` - Admin dashboard (route: `admin.dashboard`)
- `POST /admin/logout` - Logout admin (route: `admin.logout`)

## Features

### Login Page
- Clean, modern design
- Two-column layout (desktop)
- Mobile responsive
- Email and password validation
- Remember me functionality
- Error message display
- Field-level error indicators

### Authentication
- Email and password validation
- Admin role verification
- Session management
- Password hashing (bcrypt)
- Remember token support

### Security
- CSRF token protection
- Password validation
- Admin role verification
- Middleware protection for admin routes
- Session regeneration after login

## Creating Admin Users Programmatically

### Method 1: Via Tinker
```bash
php artisan tinker

>>> use App\Models\User;
>>> User::create([
...   'name' => 'New Admin',
...   'email' => 'newadmin@example.com',
...   'password' => bcrypt('password'),
...   'is_admin' => true,
... ]);
```

### Method 2: Via Command (Create if needed)
Create an Artisan command for easier admin creation:
```bash
php artisan make:command CreateAdminUser
```

## Logout
Admin can logout by clicking logout button in dashboard header or by:
```php
POST /admin/logout
```

## Next Steps

1. **Create Admin Dashboard Sections**
   - Products management
   - Categories management
   - Orders management
   - Users management
   - Settings management

2. **Create Resource Controllers**
   - ProductController
   - CategoryController
   - OrderController
   - UserController
   - SettingController

3. **Add More Features**
   - Password reset
   - Two-factor authentication
   - Admin activity logging
   - Role-based access control

4. **Customize Login Page**
   - Update colors and branding
   - Add forgot password link
   - Add company logo

## Troubleshooting

### Login not working
- Ensure database is migrated: `php artisan migrate`
- Ensure admin users are seeded: `php artisan db:seed`
- Check that user has `is_admin = 1` in database

### Middleware not protecting routes
- Check bootstrap/app.php has middleware registered
- Ensure middleware alias is `is_admin`
- Check routes/web.php uses correct middleware name

### Session issues
- Clear session: `php artisan cache:clear`
- Clear config: `php artisan config:clear`
- Clear route cache: `php artisan route:clear`

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Admin/
│   │       └── AuthController.php
│   └── Middleware/
│       └── IsAdmin.php
└── Models/
    └── User.php

resources/
└── views/
    └── admin/
        ├── auth/
        │   └── login.blade.php
        ├── layouts/
        │   └── app.blade.php
        └── pages/
            └── dashboard.blade.php

database/
├── migrations/
│   └── 0001_01_01_000000_create_users_table.php
└── seeders/
    ├── AdminSeeder.php
    └── DatabaseSeeder.php
```

## Security Recommendations

1. Change default admin password immediately
2. Use strong, unique passwords
3. Implement two-factor authentication
4. Log admin activities
5. Use HTTPS in production
6. Regularly review admin access
7. Keep Laravel updated
8. Use environment variables for sensitive data
