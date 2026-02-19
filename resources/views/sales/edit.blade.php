@extends('layouts.app')
@section('title', 'Edit Sale')
@section('sales-open', 'menu-open')
@section('sales-expanded', 'true')
@section('sales-show', 'show')
@section('sales', 'active')
@section('content')
<div class="container mt-3">
    <h1 class="mb-4">កែប្រែការលក់</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card" style="width: 97%;">
        <div class="card-body">
            <form action="{{ route('sales.update', $sale) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="product_id" class="form-label">ផលិតផល</label>
                    <select name="product_id" id="product_id" class="form-control" required>
                        <option value="">ជ្រើសរើសផលិតផល</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" {{ $product->id == $sale->product_id ? 'selected' : '' }}>
                                {{ $product->name }} (ស្តុក: {{ $product->qty }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="customer_id" class="form-label">អតិថិជន</label>
                    <select name="customer_id" id="customer_id" class="form-control" required>
                        <option value="">ជ្រើសរើសអតិថិជន</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" {{ $customer->id == $sale->customer_id ? 'selected' : '' }}>
                                {{ $customer->first_name }} {{ $customer->last_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">បរិមាណ</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', $sale->quantity) }}" required min="1">
                    @error('quantity')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="sale_date" class="form-label">កាលបរិច្ឆេទ</label>
                    <input type="datetime-local" name="sale_date" id="sale_date" class="form-control" value="{{ old('sale_date', $sale->sale_date->format('Y-m-d\TH:i')) }}" required>
                    @error('sale_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">កែប្រែការលក់</button>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">ត្រឡប់ក្រោយ</a>
            </form>
        </div>
    </div>
</div>
@endsection
