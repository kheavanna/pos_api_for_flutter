@extends('layouts.app')
@section('title', 'Purchase')
@section('purchases-open', 'menu-open')
@section('purchases-expanded', 'true')
@section('purchases-show', 'show')
@section('purchases', 'active')
@section('content')
<br>
<div class="d-flex justify-content-between align-items-center mb-1">
    <h3 style="margin-left: 20px;">ការទិញចូល</h3>
    <a href="{{ route('purchases.create') }}" type="button" class="btn btn-primary" style="margin-right: 25px; border-radius: 100px;">
        <i class="bi bi-plus-lg"></i>
    </a>
</div>
@if (session('success'))
    <div class="alert alert-dismissible fade show" role="alert" style="width: 97%; margin-left: 20px; height: 70px; background-color: rgb(70, 184, 70); color: white;">
        {{ session('success') }}
        <button style="color: white;" type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="card" style="width: 97%; margin-left: 20px;">
    <div class="card-body">
        {{-- <form method="GET" action="{{ route('purchase.index') }}" class="mb-2 d-flex justify-content-end">
            <div style="width: 200px; position: relative;">
                <input type="text" name="search" class="form-control" placeholder="ស្វែងរក..." id="search-input" value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-sm" style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" title="ស្វែងរក">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form> --}}
        <div class="col-xs-12">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover table_report" style="margin-bottom:5px;" id="purchase-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white; width: 10px;">{{ __('code') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('purchase_date') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('product_name') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('supplier_name') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('unit_price') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('quantity') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white; width: 20px;">{{ __('total_amount') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white; width: 100px;">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody id="purchase-table-body">
                        @php
                            $total = 0;
                        @endphp
                        @foreach ($purchases as $purchase)
                            @php
                                $total += $purchase->unit_price * $purchase->quantity;
                            @endphp
                            <tr>
                                <td>{{ $purchase->id }}</td>
                                <td>{{ $purchase->purchase_date }}</td>
                                <td>{{ $purchase->product_name }}</td>
                                <td>{{ $purchase->supplier_name }}</td>
                                <td>{{ $purchase->unit_price }}$</td>
                                <td>{{ $purchase->quantity }}</td>
                                <td>{{ $purchase->unit_price * $purchase->quantity }}$</td>
                                <td>
                                    <a href="{{ route('purchases.edit', $purchase->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-fill"></i></a>
                                    <form action="{{ route('purchases.destroy', $purchase->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('តើអ្នកប្រាកដទេថាចង់លុបការលក់នេះ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash-fill"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

