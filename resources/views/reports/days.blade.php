@extends('layouts.app')
@section('title', 'Daily Sales Reports')
@section('reports-open', 'menu-open')
@section('reports-expanded', 'true')
@section('reports-show', 'show')
@section('reports', 'active')
@section('content')
    <div class="card-header">
        <h3 class="card-title">របាយការណ៍លក់ប្រចាំថ្ងៃ</h3>
    </div><br>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .print-area,
            .print-area * {
                visibility: visible;
            }

            .print-area {
                margin-top: -100px;
            }

            .print-area th {
                background-color: #323131;
                color: white;
            }

            .print-area tfoot td {
                background-color: #323131;
                color: white;
                font-weight: bold;
            }

            @page {
                margin: 0cm;
                /* Consistent margins for print */
                margin-top: -100px;
            }
        }
    </style>
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.days') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="start_date">កាលបរិច្ឆេទចាប់ផ្តើម</label>
                            <input type="datetime" name="start_date" class="form-control datetimepicker" id="date">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="end_date">កាលបរិច្ឆេទបញ្ចប់</label>
                            <input type="datetime" name="end_date" class="form-control datetimepicker" id="date">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="customer_id">អតិថិជន</label>
                            <select name="customer_id" class="form-control">
                                <option value="">ជ្រើសរើសអតិថិជន</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ $request->customer_id == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->first_name }} {{ $customer->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="category_id">ប្រភេទផលិតផល</label>
                            <select name="category_id" class="form-control" id="category_id">
                                <option value="">ជ្រើសរើសប្រភេទ</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $request->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="product_id">ផលិតផល</label>
                            <select name="product_id" class="form-control" id="product_id">
                                <option value="">ជ្រើសរើសផលិតផល</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ $request->product_id == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="search">ស្វែងរក</label>
                            <input type="text" name="search" class="form-control" value="{{ $request->search }}"
                                placeholder="ស្វែងរកលេខកូដ, ផលិតផល, អតិថិជន...">
                        </div>
                    </div>
                    <div class="col-md-3" style="margin-top: 25px;">
                        <div class="form-group" style="display: flex; justify-content: flex-end;">
                            <button type="submit" class="btn btn-primary">Generate</button>
                            <button type="button" class="btn btn-danger btn-sm me-2"
                                onclick="window.location.href='{{ route('reports.days') }}'" title="សម្អាត">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        @if ($error ?? false)
            <div class="alert alert-danger" style="width:95%; margin: auto">{{ $error }}</div>
        @endif
        <div class="card" style="width:100%; margin: auto">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="background-color: #15646f !important; color: white; width: 10px;">លេខកូដ</th>
                            <th style="background-color: #15646f !important; color: white;">កាលបរិច្ឆេទ</th>
                            <th style="background-color: #15646f !important; color: white;">ផលិតផល</th>
                            <th style="background-color: #15646f !important; color: white;">អតិថិជន</th>
                            <th style="background-color: #15646f !important; color: white;">ចំនួន</th>
                            <th style="background-color: #15646f !important; color: white;">តម្លៃ</th>
                            <th style="background-color: #15646f !important; color: white;">សរុប</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $index => $sale)
                            <tr>
                                <td>D00{{ $index + 1 }}</td>
                                <td>{{ $sale['sale_date'] }}</td>
                                <td>{{ $sale['product_name'] }}</td>
                                <td>{{ $sale['customer_name'] }}</td>
                                <td>{{ $sale['quantity'] }}</td>
                                <td>{{ number_format($sale['price'], 2) }}</td>
                                <td>{{ number_format($sale['total_amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">គ្មានទិន្នន័យលក់</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-right">សរុប:</td>
                            <td>{{ $totalQuantity }}</td>
                            <td>{{ number_format($totalAmount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>


    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            $(document).ready(function() {
                // Dynamic product dropdown
                $('#category_id').change(function() {
                    var categoryId = $(this).val();

                    $('#product_id').empty().append('<option value="">ជ្រើសរើសផលិតផល</option>');
                    if (categoryId) {
                        $.ajax({
                            url: '{{ route('reports.getProductsByCategory') }}',
                            type: 'GET',
                            data: {
                                category_id: categoryId
                            },
                            success: function(data) {
                                $.each(data, function(key, product) {
                                    $('#product_id').append('<option value="' + product.id +
                                        '">' + product.name + '</option>');
                                });
                            },
                            error: function() {
                                alert('មានបញ្ហាក្នុងការទាញទិន្នន័យផលិតផល');
                            }
                        });
                    }
                });
                $('.datetimepicker').datetimepicker({
                    format: 'YYYY-MM-DD'
                });
                $('.datepicker').datetimepicker({
                    format: 'YYYY-MM-DD',
                    showClear: true,
                    showClose: true,
                    useCurrent: false,
                    widgetPositioning: {
                        horizontal: 'auto',
                        vertical: 'bottom'
                    },
                    widgetParent: $('.dataTable tfoot')
                });
                var ctx = document.getElementById('salesChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        datasets: [{
                            label: 'ទឹកប្រាក់លក់សរុប (រៀល)',
                            // data: @json($chartData['data']),
                            backgroundColor: 'rgba(54, 162, 235, 0.5)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'ទឹកប្រាក់ (រៀល)'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'កាលបរិច្ឆេទ'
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
            });
        </script>
    @endpush
@endsection
