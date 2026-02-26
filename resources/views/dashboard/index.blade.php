@extends('layouts.app')
@section('title', 'Dashboard')
@section('dashboard', 'active')

@section('content')
    <style>
        :root {
            --primary-blue: #1a237e;
            --success-green: #2e7d32;
            --warning-orange: #ef6c00;
            --info-blue: #0277bd;
        }

        body {
            background-color: #f8f9fa;
        }

        /* Stat Cards */
        .dashboard-row .card {
            border: none;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(.25, .8, .25, 1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            background: #fff;
            position: relative;
            overflow: hidden;
        }

        .dashboard-row .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 20px rgba(26, 35, 126, 0.12);
        }

        /* Icon Styling */
        .icon-box {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
        }

        .icon-box i {
            font-size: 1.6rem;
            color: #fff;
        }

        /* Custom Colors for Cards */
        .bg-primary-soft {
            background: linear-gradient(135deg, #e8eaf6 0%, #c5cae9 100%);
        }

        .bg-primary-soft .icon-box {
            background: var(--primary-blue);
        }

        .bg-success-soft {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        }

        .bg-success-soft .icon-box {
            background: var(--success-green);
        }

        .bg-warning-soft {
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        }

        .bg-warning-soft .icon-box {
            background: var(--warning-orange);
        }

        .bg-info-soft {
            background: linear-gradient(135deg, #e1f5fe 0%, #b3e5fc 100%);
        }

        .bg-info-soft .icon-box {
            background: var(--info-blue);
        }

        /* Chart Cards */
        .chart-card {
            background: #ffffff;
            border-radius: 16px;
            border: none;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        .chart-title {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 1.15rem;
            margin-bottom: 1.5rem;
        }

        /* Stats Text */
        .stat-label {
            color: #546e7a;
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            color: var(--primary-blue);
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1;
        }

        .alert-custom {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 10px rgba(70, 184, 70, 0.2);
        }
    </style>

    <div class="container-fluid py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show alert-custom px-4 py-3 mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row dashboard-row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-primary-soft h-100">
                    <div class="card-body">
                        <div class="icon-box">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div class="stat-label">{{ __('Total Products') }}</div>
                        <div class="stat-value mt-2">{{ number_format($totalProducts ?? 0) }}</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-success-soft h-100">
                    <div class="card-body">
                        <div class="icon-box">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-label">{{ __('Total Customers') }}</div>
                        <div class="stat-value mt-2">{{ number_format($totalUsers ?? 0) }}</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-warning-soft h-100">
                    <div class="card-body">
                        <div class="icon-box">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="stat-label">{{ __('Total Categories') }}</div>
                        <div class="stat-value mt-2">{{ number_format($totalCategories ?? 0) }}</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card bg-info-soft h-100">
                    <div class="card-body">
                        <div class="icon-box">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div class="stat-label">{{ __('Total Sales') }}</div>
                        <div class="stat-value mt-2">${{ number_format($totalProductValue ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="chart-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="chart-title mb-0"><i class="fas fa-chart-bar me-2"></i>Top Selling Products</h3>
                        <span class="badge bg-light text-dark p-2">Monthly Update</span>
                    </div>
                    <div style="height: 400px;">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="chart-card text-center">
                    <h3 class="chart-title text-start"><i class="fas fa-chart-pie me-2"></i>Data Distribution</h3>
                    <div style="height: 350px;">
                        <canvas id="trafficChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Sales Bar Chart ---
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            const gradient = salesCtx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, '#15646f');
            gradient.addColorStop(1, '#15646f');

            new Chart(salesCtx, {
                type: 'bar',
                data: {
                    labels: ['RG59 16060', 'Master Link', 'Conduit', 'CAT6 Indoor', 'RG59 C24',
                        'CAT6 Meter', 'Charge', 'EZVIZ', 'RG59', 'Master Meter'
                    ],
                    datasets: [{
                        label: 'Units Sold',
                        data: [815, 158, 150, 122, 90, 68, 50, 36, 22, 20],
                        backgroundColor: gradient,
                        borderRadius: 8,
                        barPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                borderDash: [5, 5],
                                drawBorder: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // --- Traffic Doughnut Chart ---
            const trafficCtx = document.getElementById('trafficChart').getContext('2d');
            new Chart(trafficCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Products', 'Users', 'Categories'],
                    datasets: [{
                        data: [{{ $totalProducts }}, {{ $totalUsers }}, {{ $totalCategories }}],
                        backgroundColor: ['#15646f', '#4caf50', '#ff9800'],
                        hoverOffset: 15,
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
