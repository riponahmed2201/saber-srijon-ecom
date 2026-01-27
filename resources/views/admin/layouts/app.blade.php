<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Admin Dashboard">
    <meta name="keywords" content="admin, dashboard, panel">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard - ' . config('app.name'))</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}" type="text/css">

    @stack('styles')
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar Begin -->
        <aside class="sidebar">
            <div class="sidebar__logo">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('assets/web/img/logo.png') }}" alt="Logo">
                </a>
            </div>
            <nav class="sidebar__nav">
                <ul>
                    <li class="active">
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="fa fa-dashboard"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.products.index') }}">
                            <i class="fa fa-box"></i> Products
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.categories.index') }}">
                            <i class="fa fa-list"></i> Categories
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.orders.index') }}">
                            <i class="fa fa-shopping-bag"></i> Orders
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index') }}">
                            <i class="fa fa-users"></i> Users
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.settings.index') }}">
                            <i class="fa fa-cog"></i> Settings
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>
        <!-- Sidebar End -->

        <!-- Main Content Begin -->
        <main class="main-content">
            <!-- Header Begin -->
            <header class="header">
                <div class="header__left">
                    <button class="sidebar__toggle">
                        <i class="fa fa-bars"></i>
                    </button>
                    <div class="header__search">
                        <input type="text" placeholder="Search...">
                        <button><i class="fa fa-search"></i></button>
                    </div>
                </div>
                <div class="header__right">
                    <div class="header__notification">
                        <a href="#">
                            <i class="fa fa-bell"></i>
                            <span class="badge">3</span>
                        </a>
                    </div>
                    <div class="header__profile">
                        <div class="profile__avatar">
                            <img src="{{ asset('assets/admin/img/avatar.jpg') }}" alt="Avatar">
                        </div>
                        <div class="profile__info">
                            <h6>{{ auth()->user()->name ?? 'Admin' }}</h6>
                            <p>Administrator</p>
                        </div>
                        <div class="profile__menu">
                            <ul>
                                <li><a href="{{ url('/dashboard') }}">Profile</a></li>
                                <li><a href="#">Settings</a></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" style="background: none; border: none; cursor: pointer;">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Header End -->

            <!-- Content Begin -->
            <div class="content">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h4 class="alert-heading">Error!</h4>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
            <!-- Content End -->

            <!-- Footer Begin -->
            <footer class="footer">
                <div class="footer__left">
                    <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                </div>
                <div class="footer__right">
                    <a href="#">About</a>
                    <a href="#">Privacy</a>
                    <a href="#">Terms</a>
                </div>
            </footer>
            <!-- Footer End -->
        </main>
        <!-- Main Content End -->
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/admin/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/main.js') }}"></script>

    @stack('scripts')
</body>

</html>
