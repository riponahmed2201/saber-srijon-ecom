# Laravel Frontend Layout Documentation

## Layout Structure

আপনার Laravel প্রজেক্টের জন্য একটি পেশাদার মাস্টার layout তৈরি করা হয়েছে যা সব পেজে ব্যবহার করা যাবে।

## Files Created

### 1. **resources/views/layouts/app.blade.php** (Main Layout)
মাস্টার layout file যা সব page এ extend করা হয়।

**Features:**
- CSRF Token support
- Dark mode support
- Responsive design
- Navigation এবং Footer include করে
- Vite asset support

**Usage:**
```blade
@extends('layouts.app')
@section('title', 'Page Title')
@section('content')
    <!-- Your content here -->
@endsection
```

### 2. **resources/views/layouts/navigation.blade.php** (Navigation Bar)
Top navigation bar with:
- Brand/Logo
- Quick links (Home, About, Services, Contact)
- Authentication links (Login/Register/Logout)
- User dropdown menu
- Responsive design

### 3. **resources/views/layouts/footer.blade.php** (Footer)
Footer section with:
- Brand information
- Quick links
- Support links
- Newsletter subscription
- Social media links
- Copyright information

### 4. **resources/views/welcome.blade.php** (Updated)
Welcome page যা নতুন layout extend করে।

**Sections:**
- Hero section with CTA buttons
- Features grid (3 columns)
- Call-to-action section

## Styling

প্রজেক্টে **Tailwind CSS** দিয়ে styling করা হয়েছে।

### Color Scheme:
- **Light Mode:** 
  - Background: `#FDFDFC`
  - Text: `#1b1b18`
  - Borders: `#e3e3e0`
  - Accents: `#F53003` (Red)

- **Dark Mode:**
  - Background: `#0a0a0a`
  - Text: `#EDEDEC`
  - Borders: `#3E3E3A`
  - Accents: `#FF4433` (Red)

## How to Extend

নতুন পেজ তৈরি করতে:

```blade
@extends('layouts.app')

@section('title', 'My Page Title')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <!-- Your page content -->
</div>
@endsection
```

## Navigation Routes

Navigation bar এ following routes available:
- Home: `/` (welcome)
- Login: `route('login')`
- Register: `route('register')`
- Dashboard: `/dashboard` (after login)

## Responsive Breakpoints

- Mobile (default)
- Tablet: `md:` (768px)
- Desktop: `lg:` (1024px)

## Dark Mode

Dark mode automatically enables based on system preference using CSS media query:
```css
@media (prefers-color-scheme: dark)
```

User এর system theme automatically follow করবে।

## Features

✅ Responsive Design
✅ Dark Mode Support
✅ Navigation Bar with Auth
✅ Footer with Multiple Sections
✅ Tailwind CSS
✅ SVG Icons
✅ Hover Effects
✅ Smooth Transitions

## Next Steps

1. Customize navigation links in `resources/views/layouts/navigation.blade.php`
2. Update footer information in `resources/views/layouts/footer.blade.php`
3. Add more pages extending `layouts.app`
4. Customize colors in `resources/css/app.css` theme section

---

Happy coding! 🚀
