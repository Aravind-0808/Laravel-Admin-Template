@extends('adminlte::page')

@section('title', 'E-commerce Dashboard')

@section('content_header')
    <div class="content-header-wrapper p-2">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="dashboard-title">
                <h1 class="m-0 text-dark d-flex align-items-center">
                    <i class="fas fa-tachometer-alt text-primary mr-2"></i>
                    E-commerce Dashboard
                    <span class="badge badge-primary ml-2 px-2 py-1" style="font-size: 12px;">Live</span>
                </h1>
                <p class="text-muted mb-0 mt-1" style="font-size: 14px;">
                    <i class="far fa-clock mr-1"></i> Last updated: <span id="lastUpdate">{{ now()->format('M d, Y h:i A') }}</span>
                </p>
            </div>
            <div class="dashboard-controls d-flex align-items-center mt-3 mt-md-0">
                <div class="date-range-wrapper mr-2 position-relative">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-primary border-primary text-white">
                                <i class="far fa-calendar-alt"></i>
                            </span>
                        </div>
                        <select id="dateRange" class="form-control border-primary text-primary font-weight-bold" style="min-width: 150px;">
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                            <option value="month" selected>This Month</option>
                            <option value="year">This Year</option>
                        </select>
                    </div>
                </div>
                <button id="refreshDashboard" class="btn btn-primary d-flex align-items-center">
                    <i class="fas fa-sync-alt mr-1"></i>
                    <span>Refresh</span>
                </button>
            </div>
        </div>
    </div>

    <style>
        .content-header-wrapper {
            transition: all 0.3s ease;
        }
        .content-header-wrapper:hover {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.1) !important;
        }
        #dateRange {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        #dateRange:hover {
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.15);
        }
        #refreshDashboard {
            transition: all 0.3s ease;
            font-weight: 500;
        }
        #refreshDashboard:hover {
            transform: scale(1.02);
        }
        #refreshDashboard:active {
            transform: scale(0.98);
        }
        .badge {
            transition: all 0.3s ease;
        }
        .dashboard-title:hover .badge {
            transform: scale(1.1);
        }
        @media (max-width: 768px) {
            .dashboard-controls {
                width: 100%;
                justify-content: space-between;
            }
            .date-range-wrapper {
                flex-grow: 1;
                margin-right: 1rem !important;
            }
        }
    </style>
@stop

@section('content')
<div class="row">
    <!-- Card 1 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ 15 }}</h3>
                <p>New Orders</p>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>₹{{ number_format(20/1000, 1) }}K</h3>
                <p>Revenue</p>
            </div>
            <div class="icon">
                <i class="fas fa-rupee-sign"></i>
            </div>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ 20 }}</h3>
                <p>New Customers</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-plus"></i>
            </div>
        </div>
    </div>

    <!-- Card 4 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ 10 }}</h3>
                <p>Products</p>
            </div>
            <div class="icon">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>

    <!-- Card 5 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ 20 }}</h3>
                <p>Visitors</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Card 6 -->
    <div class="col-lg-2 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ 75 }}%</h3>
                <p>Performance</p>
            </div>
            <div class="icon">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
    </div>
</div>

<!-- Row for Graphs -->
<div class="row mt-4">
    <!-- Users per Role Chart -->
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Users per Role</h3>
            </div>
            <div class="card-body">
                <canvas id="roleChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- User Registrations Over Time Chart -->
    <div class="col-md-6">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">User Registrations (Last 12 Months)</h3>
            </div>
            <div class="card-body">
                <canvas id="lineChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Chart 1 -->
    <div class="col-md-6 mt-3">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Sales Performance</h3>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Chart 2 -->
    <div class="col-md-6 mt-3">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Product Categories</h3>
            </div>
            <div class="card-body">
                <canvas id="categoriesChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let roleChart, lineChart, salesChart, categoriesChart;

    function initCharts() {
        // Users per Role Chart (Bar Chart)
        var ctx1 = document.getElementById('roleChart').getContext('2d');
        roleChart = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['Admin', 'Manager', 'Customer', 'Guest', 'Vendor'],
                datasets: [{
                    label: 'Number of Users',
                    data: [5, 12, 145, 23, 8],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)'
                    ],
                    borderWidth: 2,
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                animation: { duration: 750 },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 20
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });

        // User Registrations Over Time Chart (Line Chart)
        var ctx2 = document.getElementById('lineChart').getContext('2d');
        lineChart = new Chart(ctx2, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'New User Registrations',
                    data: [12, 19, 15, 25, 32, 28, 35, 42, 38, 45, 50, 48],
                    backgroundColor: 'rgba(40, 167, 69, 0.2)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(40, 167, 69, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                animation: { duration: 750 },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 10
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });

        // Sales Performance Chart (Area Chart)
        var ctx3 = document.getElementById('salesChart').getContext('2d');
        salesChart = new Chart(ctx3, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Sales (₹ in thousands)',
                    data: [45, 59, 48, 72],
                    backgroundColor: 'rgba(255, 193, 7, 0.3)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(255, 193, 7, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                animation: { duration: 750 },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 20
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });

        // Product Categories Chart (Doughnut Chart)
        var ctx4 = document.getElementById('categoriesChart').getContext('2d');
        categoriesChart = new Chart(ctx4, {
            type: 'doughnut',
            data: {
                labels: ['Electronics', 'Clothing', 'Food & Beverage', 'Books', 'Home & Garden'],
                datasets: [{
                    label: 'Products',
                    data: [65, 45, 30, 25, 35],
                    backgroundColor: [
                        'rgba(23, 162, 184, 0.8)',
                        'rgba(220, 53, 69, 0.8)',
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(108, 117, 125, 0.8)'
                    ],
                    borderColor: [
                        'rgba(23, 162, 184, 1)',
                        'rgba(220, 53, 69, 1)',
                        'rgba(40, 167, 69, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(108, 117, 125, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                animation: { duration: 750 },
                plugins: {
                    legend: {
                        display: true,
                        position: 'right'
                    }
                }
            }
        });
    }

    function updateLastUpdateTime() {
        const now = new Date();
        const options = { 
            month: 'short', 
            day: 'numeric', 
            year: 'numeric',
            hour: 'numeric',
            minute: 'numeric',
            hour12: true
        };
        document.getElementById('lastUpdate').textContent = now.toLocaleDateString('en-US', options);
    }

    // Initialize charts
    initCharts();

    // Setup event listeners (optional - for future dynamic updates)
    document.getElementById('refreshDashboard').addEventListener('click', function() {
        updateLastUpdateTime();
        // Refresh animation
        this.disabled = true;
        this.querySelector('.fas').classList.add('fa-spin');
        setTimeout(() => {
            this.disabled = false;
            this.querySelector('.fas').classList.remove('fa-spin');
        }, 1000);
    });
</script>
@stop
