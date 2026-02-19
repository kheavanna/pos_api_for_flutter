@extends('layouts.app')
@section('title', 'Sales')
@section('sales-open', 'menu-open')
@section('sales-expanded', 'true')
@section('sales-show', 'show')
@section('sales', 'active')
@section('content')
<br>
<div class="d-flex justify-content-between align-items-center mb-1">
    <h3 style="margin-left: 20px;">ការលក់</h3>
    <a href="{{ route('sales.create') }}" type="button" class="btn btn-primary" style="margin-right: 25px; border-radius: 100px;">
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
        <form method="GET" action="{{ route('sales.index') }}" class="mb-2 d-flex justify-content-end">
            <div style="width: 200px; position: relative;">
                <input type="text" name="search" class="form-control" placeholder="ស្វែងរក..." id="search-input" value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-sm" style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" title="ស្វែងរក">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
        <div class="col-xs-12">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover table_report" style="margin-bottom:5px;" id="sales-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white; width: 10px;">{{ __('code') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('sale_date') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('product_name') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('customer_name') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('email') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('quantity') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white; width: 40px;">{{ __('total_amount') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white; width: 10px;">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody id="sales-table-body">
                        @forelse ($sales as $i => $sale)
                            <tr>
                                <td>S00{{ $i + 1 + ($sales->currentPage() - 1) * $sales->perPage() }}</td>
                                <td style="text-align: center;">{{ $sale['sale_date'] }}</td>
                                <td style="text-align: center;">{{ $sale['product_name'] }}</td>
                                <td style="text-align: center;">{{ $sale['customer_name'] }}</td>
                                <td style="text-align: center;">{{ $sale['email'] }}</td>
                                <td style="text-align: center;">{{ $sale['quantity'] }}</td>
                                <td style="text-align: right;">{{ number_format($sale['total_amount'], 2) }}$</td>
                                <td style="display: flex; gap: 5px; justify-content: center;">
                                    <a href="{{ route('sales.edit', $sale['sale_id']) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-fill"></i></a>
                                    <form action="{{ route('sales.destroy', $sale['sale_id']) }}" method="POST" style="display:inline;" onsubmit="return confirm('តើអ្នកប្រាកដទេថាចង់លុបការលក់នេះ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash-fill"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">មិនមានទិន្នន័យការលក់</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $sales->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
    <script>
        document.getElementById('search-input').addEventListener('input', function () {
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
                const totalAmount = row.cells[6].textContent.toLowerCase();

                if (id.includes(searchInput) ||
                    saleDate.includes(searchInput) ||
                    productName.includes(searchInput) ||
                    customerName.includes(searchInput) ||
                    email.includes(searchInput) ||
                    quantity.includes(searchInput) ||
                    totalAmount.includes(searchInput)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
@endsection
