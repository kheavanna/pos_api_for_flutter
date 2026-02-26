@extends('layouts.app')
@section('title', 'Stock In/Out Report')
@section('reports-open', 'menu-open')
@section('reports-expanded', 'true')
@section('reports-show', 'show')
@section('reports', 'active')
@section('content')
    <div class="card-header">
        <h3 class="card-title">របាយការណ៍ស្តុកចូល/ចេញ</h3>
    </div><br>
    @if (session('success'))
        <div class="alert alert-dismissible fade show" role="alert"
            style="width: 97%; margin-left: 20px; height: 70px; background-color: rgb(70, 184, 70); color: white;">
            {{ session('success') }}
            <button style="color: white;" type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error') || isset($error))
        <div class="alert alert-dismissible fade show" role="alert"
            style="width: 97%; margin-left: 20px; height: 70px; background-color: rgb(255, 99, 71); color: white;">
            {{ session('error') ?? $error }}
            <button style="color: white;" type="button" class="btn-close" data-bs-dismiss="alert"
                aria-label="Close"></button>
        </div>
    @endif
    <div class="card" style="width: 97%; margin-left: 20px;">
        <div class="card-body">
            <form action="{{ route('reports.stockin_stockout') }}" method="GET">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group mb-4">
                            <label for="stockin_start_date">{{ __('Stock In Start Date') }}</label>
                            <input type="date" name="stockin_start_date" id="stockin_start_date"
                                class="form-control @error('stockin_start_date') is-invalid @enderror"
                                value="{{ request('stockin_start_date') }}">
                            @error('stockin_start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-4">
                            <label for="stockin_end_date">{{ __('Stock In End Date') }}</label>
                            <input type="date" name="stockin_end_date" id="stockin_end_date"
                                class="form-control @error('stockin_end_date') is-invalid @enderror"
                                value="{{ request('stockin_end_date') }}">
                            @error('stockin_end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-4">
                            <label for="stockout_start_date">{{ __('Stock Out Start Date') }}</label>
                            <input type="date" name="stockout_start_date" id="stockout_start_date"
                                class="form-control @error('stockout_start_date') is-invalid @enderror"
                                value="{{ request('stockout_start_date') }}">
                            @error('stockout_start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-4">
                            <label for="stockout_end_date">{{ __('Stock Out End Date') }}</label>
                            <input type="date" name="stockout_end_date" id="stockout_end_date"
                                class="form-control @error('stockout_end_date') is-invalid @enderror"
                                value="{{ request('stockout_end_date') }}">
                            @error('stockout_end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-4">
                            <label for="customer_id">{{ __('Customer') }}</label>
                            <select name="customer_id" id="customer_id"
                                class="form-control @error('customer_id') is-invalid @enderror">
                                <option value="">{{ __('All Customers') }}</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->first_name }} {{ $customer->last_name }}</option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-4">
                            <label for="category_id">{{ __('Category') }}</label>
                            <select name="category_id" id="category_id"
                                class="form-control @error('category_id') is-invalid @enderror">
                                <option value="">{{ __('All Categories') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-4">
                            <label for="product_id">{{ __('Product') }}</label>
                            <select name="product_id" id="product_id"
                                class="form-control @error('product_id') is-invalid @enderror">
                                <option value="">{{ __('All Products') }}</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ request('product_id') == $product->id ? 'selected' : '' }}>{{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <!--   <div class="col-md-3">
                                                        <div class="form-group mb-4">
                                                            <label for="search">{{ __('Search') }}</label>
                                                            <input type="text" name="search" id="search" class="form-control" value="{{ request('search') }}" placeholder="Search by ID, date, product, supplier...">
                                                        </div>
                                                    </div> -->
                    <div class="col-md-3" style="margin-top: 20px">
                        <div class="form-group mb-4">
                            <button type="submit" class="btn btn-primary">{{ __('Generate Report') }}</button>
                            <button type="button" class="btn btn-danger btn-sm me-5"
                                onclick="window.location.href='{{ route('reports.stockin_stockout') }}'" title="សម្អាត">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body">
            @if ($movements->isNotEmpty())
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="background-color: #15646f !important; color: white;">{{ __('No') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Date') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Type') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Customer') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Product') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Quantity') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Unit Price') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Total Amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movements as $movement)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $movement['date'] }}</td>
                                <td>{{ $movement['type'] }}</td>
                                <td>{{ $movement['customer_name'] ?? 'N/A' }}</td>
                                <td>{{ $movement['product_name'] }}</td>
                                <td>{{ $movement['quantity'] }}</td>
                                <td>{{ number_format($movement['unit_price'], 2) }}</td>
                                <td>{{ number_format($movement['total_amount'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="7" style="text-align: right; background-color: aqua">
                                {{ __('Total Stock In') }}</th>
                            <th style="text-align: right;">{{ $total_stock_in }}</th>
                            {{-- <th colspan="2"></th> --}}
                        </tr>
                        <tr>
                            <th colspan="7" style="text-align: right; background-color: chocolate">
                                {{ __('Total Stock Out') }}</th>
                            <th style="text-align: right;">{{ $total_stock_out }}</th>
                            {{-- <th colspan="2"></th> --}}
                        </tr>
                        {{-- <tr>
                        <th colspan="6">{{ __('Net Stock') }}</th>
                        <th>{{ $net_stock }}</th>
                        <th colspan="2"></th>
                    </tr> --}}
                    </tfoot>
                </table>
            @else
                <p class="text-muted">{{ __('No stock movements found for the selected criteria.') }}</p>
            @endif
        </div>
    @endsection
    @section('scripts')
        <script>
            //d-m-y
            document.getElementById('category_id').addEventListener('change', function() {
                const categoryId = this.value;
                const productSelect = document.getElementById('product_id');
                productSelect.innerHTML = '<option value="">{{ __('All Products') }}</option>';

                if (categoryId) {
                    fetch(`{{ route('reports.getProductsByCategory') }}?category_id=${categoryId}`)
                        .then(response => response.json())
                        .then(products => {
                            products.forEach(product => {
                                const option = document.createElement('option');
                                option.value = product.id;
                                option.text = product.name;
                                productSelect.appendChild(option);
                            });
                        })
                        .catch(error => console.error('Error fetching products:', error));
                }
            });
        </script>
    @endsection
