@extends('layouts.app')
@section('title', 'Edit Purchase')
@section('purchase-open', 'menu-open')
@section('purchase-expanded', 'true')
@section('purchase-show', 'show')
@section('purchase', 'active')
@section('content')
    <br>
    <div class="d-flex justify-content-between align-items-center mb-1">
        <h3 style="margin-left: 20px;">ការកែប្រែការទិញ</h3>
    </div>
    @if (session('success'))
        <div class="alert alert-dismissible fade show" role="alert" style="width: 97%; margin-left: 20px; height: 70px; background-color: rgb(70, 184, 70); color: white;">
            {{ session('success') }}
            <button style="color: white;" type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="card" style="width: 97%; margin-left: 20px;">
        <div class="card-body">
            <form action="{{ route('purchases.update', $purchase->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-7">
                        <div class="form-group">
                            <label for="supplier_id">{{ __('Supplier') }}</label>
                            <select name="supplier_id" id="supplier_id" class="form-control">
                                <option value="">{{ __('Select Supplier') }}</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ $purchase->supplier_id == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="form-group">
                            <label for="product_id">{{ __('Product') }}</label>
                            <select name="product_id" id="product_id" class="form-control">
                                <option value="">{{ __('Select Product') }}</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" {{ $purchase->product_id == $product->id ? 'selected' : '' }}>{{ $product->name }} ({{ $product->qty }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <div class="form-group">
                            <label for="quantity">{{ __('Quantity') }}</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" value="{{ $purchase->quantity }}" required>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="form-group">
                            <label for="unit_price">{{ __('Unit Price') }}</label>
                            <input type="number" name="unit_price" id="unit_price" class="form-control" value="{{ $purchase->unit_price }}" required>
                        </div>
                    </div>
                </div>
                <!-- <div class="row">
                    <div class="col-md-7">
                        <div class="form-group">
                            <label for="total_amount">{{ __('Total Amount') }}</label>
                            <input type="number" name="total_amount" id="total_amount" class="form-control" value="{{ $purchase->total_amount }}" required>
                        </div>
                    </div>
                </div> -->
                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
            </form>
        </div>
    </div>
@endsection
