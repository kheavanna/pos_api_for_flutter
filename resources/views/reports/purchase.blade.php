@extends('layouts.app')
@section('title', 'Purchase Report')
@section('reports-open', 'menu-open')
@section('reports-expanded', 'true')
@section('reports-show', 'show')
@section('reports', 'active')
@section('content')
    <div class="card-header">
        <h3 class="card-title">របាយការណ៍ការទិញចូល</h3>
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
            <form action="{{ route('reports.purchase') }}" method="GET">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group mb-4">
                            <label for="start_date">{{ __('Start Date') }}</label>
                            <input type="" name="start_date" id="start_date date"
                                class="form-control datetimepicker">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-4">
                            <label for="end_date">{{ __('End Date') }}</label>
                            <input type="" name="end_date" id="end_date" class="form-control datetimepicker ">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-4">
                            <label for="supplier_id">{{ __('Supplier') }}</label>
                            <select name="supplier_id" id="supplier_id"
                                class="form-control @error('supplier_id') is-invalid @enderror">
                                <option value="">{{ __('All Suppliers') }}</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}</option>
                                @endforeach
                            </select>
                            @error('supplier_id')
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
                    <!--  <div class="col-md-3">
                                    <div class="form-group mb-4">
                                        <label for="search">{{ __('Search') }}</label>
                                        <input type="text" name="search" id="search" class="form-control" value="{{ request('search') }}" placeholder="Search by ID, date, product, supplier...">
                                    </div>
                                </div> -->
                </div>
                <button type="submit" class="btn btn-primary">{{ __('Generate Report') }}</button>
                <button type="button" class="btn btn-danger btn-sm me-5"
                    onclick="window.location.href='{{ route('reports.purchase') }}'" title="សម្អាត">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </form>
            <hr>
            @if ($purchases->isNotEmpty())
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="background-color: #15646f !important; color: white;">{{ __('No') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Date') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Supplier') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Product') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Quantity') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Unit Price') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Total Amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($purchases as $index => $purchase)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($purchase->created_at)->format('Y-m-d H:i:s') }}</td>
                                <td>{{ $purchase->supplier_name }}</td>
                                <td>{{ $purchase->product_name }}</td>
                                <td>{{ $purchase->quantity }}</td>
                                <td>{{ number_format($purchase->unit_price, 2) }}$</td>
                                <td>{{ number_format($purchase->total_amount, 2) }}$</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4">{{ __('Total') }}</th>
                            <th>{{ $totalQuantity }}</th>
                            <th></th>
                            <th>{{ number_format($totalAmount, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
                {{ $purchases->links() }}
            @else
                <p class="text-muted">{{ __('No purchases found for the selected criteria.') }}</p>
            @endif
        </div>
    </div>
@endsection
