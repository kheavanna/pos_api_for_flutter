@extends('layouts.app')
@section('title', 'Sales Reports')
@section('reports-open', 'menu-open')
@section('reports-expanded', 'true')
@section('reports-show', 'show')
@section('reports', 'active')
@section('content')
    <div class="card-header">
        <h3 class="card-title">របាយការណ៍លក់</h3>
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
    <div class="card" style="width:95%; margin: auto">
        <div class="card-body">
            @if (isset($error))
                <div class="alert alert-danger">
                    {{ $error }}
                </div>
            @endif
            <form method="GET" action="{{ route('reports.index') }}"
                class="mb-2 d-flex justify-content-end align-items-center">
                <div class="me-2" style="width: 250px;">
                    <select name="customer_id" class="form-control" id="customer-select">
                        <option value="">ជ្រើសរើសអតិថិជន</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->first_name }} {{ $customer->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="me-2" style="width: 250px;">
                    <select name="category_id" class="form-control" id="category-select">
                        <option value="">ជ្រើសរើសប្រភេទផលិតផល</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="me-2" style="width: 250px;">
                    <select name="product_id" class="form-control" id="product-select">
                        <option value="">ជ្រើសរើសផលិតផល</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}"
                                {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                    <span id="product-loading"
                        style="display: none; position: absolute; top: 50%; right: 10px; transform: translateY(-50%);">Loading...</span>
                </div>
                <div class="me-2" style="width: 200px;">
                    <input type="datetime" name="start_date" class="form-control datetimepicker" id="date"
                        placeholder="កាលបរិច្ឆេទចាប់ផ្តើម">
                </div>
                <div class="me-2" style="width: 200px;">
                    <input type="datetime" name="end_date" class="form-control datetimepicker" id="date"
                        placeholder="កាលបរិច្ឆេទបញ្ចប់">
                </div>
                <div class="me-2" style="width: 200px; position: relative;">
                    <input type="text" name="search" class="form-control" placeholder="ស្វែងរក..." id="search-input"
                        value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary btn-sm"
                        style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" title="ស្វែងរក">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <button type="button" class="btn btn-danger btn-sm me-2"
                    onclick="window.location.href='{{ route('reports.index') }}'" title="សម្អាត">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
                <button type="button" class="btn btn-primary btn-sm" onclick="printWindow()" title="បោះពុម្ព">
                    <i class="bi bi-printer"></i>
                </button>
            </form>
            <div class="col-xs-12 print-area" style="margin-top: 20px;">
                <div class="mb-3">
                    <h5 class="text-center">របាយការណ៍លក់</h5>
                    <div class="filter-summary">
                        @if ($request->start_date || $request->end_date)
                            <p>កាលបរិច្ឆេទ: {{ $request->start_date ?? 'គ្មាន' }} ដល់ {{ $request->end_date ?? 'គ្មាន' }}
                            </p>
                        @endif
                        @if ($request->customer_id)
                            <p>អតិថិជន: {{ $request->customer_id }}</p>
                        @endif
                        @if ($request->category_id)
                            <p>ប្រភេទផលិតផល: {{ $request->category_id }}</p>
                        @endif
                        @if ($request->product_id)
                            <p>ផលិតផល: {{ $request->product_id }}</p>
                        @endif
                        @if ($request->search)
                            <p>ស្វែងរក: {{ $request->search }}</p>
                        @endif
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover table_report" style="margin-bottom:5px;"
                        id="sales-table">
                        <thead>
                            <tr>
                                <th style="background-color: #15646f !important; color: white;">{{ __('code') }}</th>
                                <th style="background-color: #15646f !important; color: white;">{{ __('sale_date') }}</th>
                                <th style="background-color: #15646f !important; color: white;">{{ __('product') }}</th>
                                <th style="background-color: #15646f !important; color: white;">{{ __('Customer') }}</th>
                                <th style="background-color: #15646f !important; color: white;">{{ __('email') }}</th>
                                <th style="background-color: #15646f !important; color: white;">{{ __('quantity') }}</th>
                                <th style="background-color: #15646f !important; color: white;">{{ __('Price') }}</th>
                                <th style="background-color: #15646f !important; color: white;">{{ __('total_amount') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody id="sales-table-body">
                            @forelse ($sales as $i => $sale)
                                <tr>
                                    <td style="width: 10px;">SOO{{ $i + 1 }}</td>
                                    <td>{{ $sale['sale_date'] }}</td>
                                    <td>{{ $sale['product_name'] }}</td>
                                    <td>{{ $sale['customer_name'] }}</td>
                                    <td>{{ $sale['email'] }}</td>
                                    <td>{{ $sale['quantity'] }}</td>
                                    <td style="text-align: right;">{{ number_format($sale['price'], 2) }} $</td>
                                    <td style="text-align: right;">{{ number_format($sale['total_amount'], 2) }} $</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">មិនមានទិន្នន័យការលក់</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end">{{ __('total') }}</td>
                                <td class="text-end">{{ $totalQuantity }}</td>
                                <td class="text-end"></td>
                                <td class="text-end">{{ number_format($totalAmount, 2) }} $</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');

        // Client-side search
        document.getElementById('search-input').addEventListener('input', function() {
            const searchInput = this.value.toLowerCase();
            const tableBody = document.getElementById('sales-table-body');
            const rows = tableBody.getElementsByTagName('tr');
            for (let row of rows) {
                const id = row.cells[0].textContent.toLowerCase();
                const saleDate = row.cells[1].textContent.toLowerCase();
                const productName = row.cells[2].textContent.toLowerCase();
                const customerName = row.cells[3].textContent.toLowerCase();
                const email = row.cells[4].textContent.toLowerCase();
                const quantity = row.cells[5].textContent.toLowerCase();
                const price = row.cells[6].textContent.toLowerCase();
                const totalAmount = row.cells[7].textContent.toLowerCase();
                if (id.includes(searchInput) ||
                    saleDate.includes(searchInput) ||
                    productName.includes(searchInput) ||
                    customerName.includes(searchInput) ||
                    email.includes(searchInput) ||
                    quantity.includes(searchInput) ||
                    price.includes(searchInput) ||
                    totalAmount.includes(searchInput)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });

        // Dynamic product dropdown based on category
        document.getElementById('category-select').addEventListener('change', function() {
            const categoryId = this.value;
            const productSelect = document.getElementById('product-select');
            const loadingSpinner = document.getElementById('product-loading');
            productSelect.innerHTML = '<option value="">ជ្រើសរើសផលិតផល</option>';
            loadingSpinner.style.display = 'block';
            if (categoryId) {
                fetch(`/reports/products?category_id=${categoryId}`)
                    .then(response => response.json())
                    .then(products => {
                        products.forEach(product => {
                            const option = document.createElement('option');
                            option.value = product.id;
                            option.textContent = product.name;
                            productSelect.appendChild(option);
                        });
                        loadingSpinner.style.display = 'none';
                    })
                    .catch(error => {
                        console.error('Error fetching products:', error);
                        alert('មានបញ្ហាក្នុងការទាញផលិតផល។ សូមព្យាយាមម្តងទៀត។');
                        loadingSpinner.style.display = 'none';
                    });
            } else {
                // @foreach ($products as $product)
                const option = document.createElement('option');
                option.value = '{{ $product->id }}';
                option.textContent = '{{ $product->name }}';
                productSelect.appendChild(option);
                // @endforeach
                loadingSpinner.style.display = 'none';
            }
        });
        // $('.datetimepicker').datetimepicker({
        //             format: 'YYYY-MM-DD'
        //         });
        //         $('.datepicker').datetimepicker({
        //             format: 'YYYY-MM-DD',
        //             showClear: true,
        //             showClose: true,
        //             useCurrent: false,
        //             widgetPositioning: {
        //                 horizontal: 'auto',
        //                 vertical: 'bottom'
        //             },
        //             widgetParent: $('.dataTable tfoot')
        //         });
        // // Print function with afterprint event
        function printWindow() {
            window.addEventListener('afterprint', function() {
                window.location.reload();
            }, {
                once: true
            });
            window.print();
        }
    </script>
@endsection
