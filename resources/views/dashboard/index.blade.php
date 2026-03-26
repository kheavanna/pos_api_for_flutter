@extends('layouts.app')
@section('title', 'POS Dashboard')

@section('content')
<style>
    /* រៀបចំ Background និង Font */
    body {
        background-color: #f4f7f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Stat Cards Styles */
    .stat-card {
        border: none;
        border-radius: 4px; /* រាងជ្រុងបន្តិចដូចក្នុងរូបគំរូ */
        color: white;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .card-header-custom {
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-main-value {
        font-size: 24px;
        font-weight: bold;
        margin: 0;
        display: block;
    }

    .stat-sub-label {
        font-size: 14px;
        opacity: 0.9;
    }

    /* ពណ៌តាមប្រភេទ Card */
    .bg-currency { background-color: #5cb85c; } /* ពណ៌បៃតង */
    .bg-percentage { background-color: #d9534f; } /* ពណ៌ក្រហម */
    .bg-number { background-color: #5bc0de; } /* ពណ៌ខៀវ */
    .bg-date { background-color: #f0ad4e; } /* ពណ៌លឿង */

    /* Chart Containers */
    .chart-box {
        background: white;
        padding: 20px;
        border: 1px solid #e3e6f0;
        border-radius: 4px;
        height: 100%;
    }

    .chart-title {
        font-size: 16px;
        font-weight: bold;
        color: #333;
        margin-bottom: 20px;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="stat-card bg-currency shadow-sm">
                <div class="card-header-custom">
                    <div>
                        <span class="stat-main-value">$1,921,384.00</span>
                        <span class="stat-sub-label">Currency</span>
                    </div>
                    <i class="fas fa-caret-up fa-2x"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-percentage shadow-sm">
                <div class="card-header-custom">
                    <div>
                        <span class="stat-main-value">15%</span>
                        <span class="stat-sub-label">Percentage</span>
                    </div>
                    <i class="fas fa-caret-down fa-2x"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-number shadow-sm">
                <div class="card-header-custom">
                    <div>
                        <span class="stat-main-value">74,914</span>
                        <span class="stat-sub-label">Number</span>
                    </div>
                    <i class="fas fa-check fa-2x"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-date shadow-sm">
                <div class="card-header-custom">
                    <div>
                        <span class="stat-main-value">{{ date('d/m/Y') }}</span>
                        <span class="stat-sub-label">Date</span>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-lg-8 mb-4">
            <div class="chart-box shadow-sm">
                <h3 class="chart-title">2007 Monthly Sales + Trend</h3>
                <div style="height: 350px;">
                    <canvas id="mainSalesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="chart-box shadow-sm">
                <h3 class="chart-title">Total Invoices By Sales Rep</h3>
                <div style="height: 350px;">
                    <canvas id="repPieChart"></canvas>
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
        // --- Main Sales Bar Chart ---
        const ctxBar = document.getElementById('mainSalesChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Monthly Sales',
                    data: [65000, 32000, 48000, 31000, 64000, 50000, 38000, 56000, 50000, 75000, 42000, 60000],
                    backgroundColor: '#5bc0de',
                }, {
                    label: 'Trend',
                    data: [45000, 47000, 49000, 51000, 53000, 55000, 57000, 59000, 61000, 63000, 65000, 67000],
                    type: 'line',
                    borderColor: '#777',
                    borderDash: [5, 5],
                    fill: false,
                    pointRadius: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });

        // --- Sales Rep Pie Chart ---
        const ctxPie = document.getElementById('repPieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: ['Rep A', 'Rep B', 'Rep C', 'Rep D', 'Rep E'],
                datasets: [{
                    data: [207, 176, 159, 123, 90],
                    backgroundColor: ['#d9534f', '#5cb85c', '#f0ad4e', '#337ab7', '#5bc0de'],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    });
</script>
@endsection