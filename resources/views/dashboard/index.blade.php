<!-- resources/views/dashboard/index.blade.php -->
@extends("layouts.app")
@section("title", "Dashboard")
@section("dashboard", "active")
@section("content")
<style>
/* Same CSS as provided */
.dashboard-row .card {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    min-height: 180px;
}

.dashboard-row .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(25, 35, 126, 0.2);
}

.bg-primary-light { background-color: rgba(26, 35, 126, 0.1); border: 1px solid rgba(26, 35, 126, 0.15); }
.bg-success-light { background-color: rgba(76, 175, 80, 0.1); border: 1px solid rgba(76, 175, 80, 0.15); }
.bg-warning-light { background-color: rgba(255, 152, 0, 0.1); border: 1px solid rgba(255, 152, 0, 0.15); }
.bg-info-light { background-color: rgba(33, 150, 243, 0.1); border: 1px solid rgba(33, 150, 243, 0.15); }

.icon-box {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    overflow: hidden;
}
.bg-primary-light .icon-box { background: #1a237e; }
.bg-success-light .icon-box { background: #4caf50; }
.bg-warning-light .icon-box { background: #ff9800; }
.bg-info-light .icon-box { background: #2196f3; }

.icon-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 8px;
}

.icon-box i {
    font-size: 1.5rem;
    color: white;
}

.card-title {
    color: #1a237e;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.card-text {
    color: #455a64;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0;
}

.analytics-section, .members-section {
    margin-top: 2rem;
}

.chart-card, .members-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    border: 1px solid #e0e7ff;
    box-shadow: 0 4px 6px rgba(25, 35, 126, 0.05);
}

.chart-header, .members-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.chart-title, .members-title {
    color: #1a237e;
    font-size: 1.25rem;
    font-weight: 600;
}

.chart-container {
    position: relative;
    height: 300px;
}

.legend-item {
    margin-left: 1rem;
    font-size: 0.9rem;
}

.legend-item i {
    margin-right: 0.3rem;
}

.members-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
    text-align: center;
}

.members-grid .member-img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    margin: 0 auto 1rem;
}

.members-grid .member-name {
    font-weight: 600;
    color: #1a237e;
    margin-bottom: 0.25rem;
}

.members-grid .member-date {
    font-size: 0.85rem;
    color: #6c757d;
}

@media (max-width: 768px) {
    .dashboard-row .col-sm-6 {
        margin-bottom: 1.5rem;
    }
    .card-text {
        font-size: 1.75rem;
    }

    .members-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="container-fluid py-2">
    @if (session('success'))
    <div class="alert alert-dismissible fade show" role="alert" style="width: 97%; margin-left: 20px; height: 70px; background-color: rgb(70, 184, 70); color: white;">
        {{ session('success') }}
        <button style="color: white;" type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <div class="row dashboard-row">
        <!-- Total Products -->
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card bg-primary-light">
                <div class="card-body">
                    <div class="icon-box">
                        @if(file_exists(public_path('assets/img/product-icon.png')))
                            <img src="{{ asset('assets/img/product-icon.png') }}" alt="Products Icon">
                        @else
                            <i class="{{ config('app.icon_library', 'fas') }} fa-box"></i>
                        @endif
                    </div>
                    <h5 class="card-title">{{ __('Total_Products') }}</h5><br>
                    <p class="card-text" style="font-size: 2.75rem; font-weight: 700; color: #1a237e;">{{ $totalProducts ?? '0' }}</p>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card bg-success-light">
                <div class="card-body">
                    <div class="icon-box">
                        @if(file_exists(public_path('assets/img/users-icon.png')))
                            <img src="{{ asset('assets/img/users-icon.png') }}" alt="Users Icon">
                        @else
                            <i class="{{ config('app.icon_library', 'fas') }} fa-users"></i>
                        @endif
                    </div>
                    <h5 class="card-title">{{ __('Total_People') }}</h5><br>
                    <p class="card-text" style="font-size: 2.75rem; font-weight: 700; color: #1a237e;">{{ $totalUsers ?? '0' }}</p>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card bg-warning-light">
                <div class="card-body">
                    <div class="icon-box">
                        @if(file_exists(public_path('assets/img/categories-icon.png')))
                            <img src="{{ asset('assets/img/categories-icon.png') }}" alt="Categories Icon">
                        @else
                            <i class="{{ config('app.icon_library', 'fas') }} fa-list"></i>
                        @endif
                    </div>
                    <h5 class="card-title">{{ __('Total_Categories') }}</h5><br>
                    <p class="card-text" style="font-size: 2.75rem; font-weight: 700; color: #1a237e;">{{ $totalCategories ?? '0' }}</p>
                </div>
            </div>
        </div>

        <!-- Total Sales -->
        <div class="col-md-3 col-sm-3 mb-4">
            <div class="card bg-info-light">
                <div class="card-body">
                    <div class="icon-box">
                        @if(file_exists(public_path('assets/img/value-icon.png')))
                            <img src="{{ asset('assets/img/value-icon.png') }}" alt="Value Icon">
                        @else
                            <i class="{{ config('app.icon_library', 'fas') }} fa-dollar-sign"></i>
                        @endif
                    </div>
                    <h5 class="card-title">{{ __('Total_Sales') }}</h5><br>
                    <p class="card-text" style="font-size: 1.75rem; font-weight: 700; color: #1a237e;">${{ number_format($totalProductValue ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Price -->
        {{-- <div class="col-md-3 col-sm-6 mb-4">
            <div class="card bg-info-light">
                <div class="card-body">
                    <div class="icon-box">
                        @if(file_exists(public_path('assets/img/price-icon.png')))
                            <img src="{{ asset('assets/img/price-icon.png') }}" alt="Price Icon">
                        @else
                            <i class="{{ config('app.icon_library', 'fas') }} fa-dollar-sign"></i>
                        @endif
                    </div>
                    <h5 class="card-title">{{ __('Total_Price') }}</h5>
                    <p class="card-text">${{ number_format($totalProductPrice ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Analytics Section -->
    <div class="row analytics-section">
        <!-- Sales Chart -->
        <div class="col-md-8">
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Sales Analytics</h3>
                    <div class="chart-legend">
                        <span class="legend-item">
                            <i class="{{ config('app.icon_library', 'fas') }} fa-circle text-primary"></i> Actual
                        </span>
                        <span class="legend-item">
                            <i class="{{ config('app.icon_library', 'fas') }} fa-circle text-muted"></i> Projection
                        </span>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Traffic Chart -->
        <div class="col-md-4">
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Traffic Sources</h3>
                </div>
                <div class="chart-container">
                    <canvas id="trafficChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Sales Line Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
        type: 'line',
        data: {
            datasets: [{
                label: 'Actual Sales',
                borderColor: '#1a237e',
                backgroundColor: '#1a237e',
                tension: 1,
                fill: false
            }, {
                label: 'Projection',
                borderColor: '#3561a4',
                backgroundColor: '#e0e7ff',
                tension: 6,
                fill: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { labels: { boxWidth: 12, padding: 20 } }
            }
        }
    });

    // Traffic Doughnut Chart
    const trafficCtx = document.getElementById('trafficChart').getContext('2d');
    new Chart(trafficCtx, {
        type: 'doughnut',
        data: {
            labels: ['totalProducts', 'totalUsers', 'totalCategories','TotalSales'],
            datasets: [{
                data: [55, 30, 15,80],
                backgroundColor: ['#1a237e', '#4caf50', '#ff5252','#1a1a1a'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, padding: 20 } }
            }
        }
    });
});
</script>
@endsection
