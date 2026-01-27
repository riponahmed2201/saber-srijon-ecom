@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard">
    <!-- Welcome Section Begin -->
    <div class="dashboard__header">
        <div class="dashboard__header__content">
            <h1>Welcome back, {{ auth()->user()->name ?? 'Admin' }}!</h1>
            <p>Here's what's happening with your store today.</p>
        </div>
        <div class="dashboard__header__date">
            <p>{{ date('F j, Y') }}</p>
        </div>
    </div>
    <!-- Welcome Section End -->

    <!-- Stats Cards Begin -->
    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="stat-card">
                <div class="stat-card__icon">
                    <i class="fa fa-shopping-bag"></i>
                </div>
                <div class="stat-card__content">
                    <h6>Total Orders</h6>
                    <p class="stat-card__value">1,234</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="stat-card">
                <div class="stat-card__icon">
                    <i class="fa fa-box"></i>
                </div>
                <div class="stat-card__content">
                    <h6>Total Products</h6>
                    <p class="stat-card__value">567</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="stat-card">
                <div class="stat-card__icon">
                    <i class="fa fa-users"></i>
                </div>
                <div class="stat-card__content">
                    <h6>Total Users</h6>
                    <p class="stat-card__value">234</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="stat-card">
                <div class="stat-card__icon">
                    <i class="fa fa-dollar"></i>
                </div>
                <div class="stat-card__content">
                    <h6>Total Revenue</h6>
                    <p class="stat-card__value">$45,123</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Stats Cards End -->

    <!-- Charts Section Begin -->
    <div class="row mt-30">
        <div class="col-lg-8">
            <div class="card">
                <div class="card__header">
                    <h5>Sales Overview</h5>
                    <div class="card__header__right">
                        <button class="btn btn-sm btn-outline-primary">This Month</button>
                    </div>
                </div>
                <div class="card__body">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card__header">
                    <h5>Top Products</h5>
                </div>
                <div class="card__body">
                    <ul class="top-products">
                        <li>
                            <div class="top-products__item">
                                <span>Organic Banana</span>
                                <strong>1,234 Sales</strong>
                            </div>
                        </li>
                        <li>
                            <div class="top-products__item">
                                <span>Fresh Tomatoes</span>
                                <strong>892 Sales</strong>
                            </div>
                        </li>
                        <li>
                            <div class="top-products__item">
                                <span>Fresh Chicken</span>
                                <strong>756 Sales</strong>
                            </div>
                        </li>
                        <li>
                            <div class="top-products__item">
                                <span>Orange</span>
                                <strong>654 Sales</strong>
                            </div>
                        </li>
                        <li>
                            <div class="top-products__item">
                                <span>Red Pepper</span>
                                <strong>432 Sales</strong>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Charts Section End -->

    <!-- Recent Orders Begin -->
    <div class="row mt-30">
        <div class="col-lg-12">
            <div class="card">
                <div class="card__header">
                    <h5>Recent Orders</h5>
                    <div class="card__header__right">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                </div>
                <div class="card__body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#12345</td>
                                    <td>John Doe</td>
                                    <td>Jan 25, 2026</td>
                                    <td>$345.00</td>
                                    <td><span class="badge bg-success">Completed</span></td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#12344</td>
                                    <td>Jane Smith</td>
                                    <td>Jan 24, 2026</td>
                                    <td>$234.50</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#12343</td>
                                    <td>Bob Johnson</td>
                                    <td>Jan 23, 2026</td>
                                    <td>$567.75</td>
                                    <td><span class="badge bg-info">Processing</span></td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Recent Orders End -->
</div>

@push('scripts')
    {{-- Add Chart.js and initialize charts here --}}
@endpush
@endsection
