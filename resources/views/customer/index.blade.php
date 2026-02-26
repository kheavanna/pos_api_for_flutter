@extends('layouts.app')
@section('title', 'Customers')
@section('customer-open', 'menu-open')
@section('customer-expanded', 'true')
@section('customer-show', 'show')
@section('customers', 'active')
@section('content')
    <br>
    <div class="d-flex justify-content-between align-items-center mb-1">
        <h3 style="margin-left: 20px;">{{ __('Customer') }}</h3>
        <a href="{{ route('customer.create') }}" type="button" class="btn btn-primary"
            style="margin-right: 25px; border-radius: 100px;">
            <i class="bi bi-plus-lg"></i>
        </a>
    </div>
    <div class="card" style="width: 97%; margin-left: 20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('customer.index') }}" class="mb-2 d-flex justify-content-end">
                <div style="width: 200px; position: relative;">
                    <input type="text" name="search" class="form-control" placeholder="Search..." id="search-input"
                        value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary btn-sm"
                        style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" title="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
            <div class="col-xs-12">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover table_report" style="margin-bottom:5px;"
                        id="customer-table">
                        <thead>
                            <tr>
                                <th class="text-left" style="background-color: 15646f !important; color: white;">
                                    {{ __('ID') }}</th>
                                <th class="text-left" style="background-color: 15646f !important; color: white;">
                                    {{ __('Name') }}</th>
                                <th class="text-left" style="background-color: 15646f !important; color: white;">
                                    {{ __('Email') }}</th>
                                <th class="text-left" style="background-color: 15646f !important; color: white;">
                                    {{ __('Phone') }}</th>
                                <th class="text-left" style="background-color: 15646f !important; color: white;">
                                    {{ __('Address') }}</th>
                                <th class="text-center" style="background-color: 15646f !important; color: white;">
                                    {{ __('Active') }}</th>
                                <th class="text-right"
                                    style="background-color: 15646f !important; color: white; width: 10px;">
                                    {{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody id="customer-table-body">
                            @foreach ($customers as $i => $customer)
                                <tr>
                                    <td class="text-left">P00{{ $i + 1 }}</td>
                                    <td class="text-left">{{ $customer->first_name }} {{ $customer->last_name }}</td>
                                    <td class="text-left">{{ $customer->email }}</td>
                                    <td class="text-left">{{ $customer->phone ?? 'N/A' }}</td>
                                    <td class="text-left">{{ $customer->address ?? 'N/A' }}</td>
                                    <td class="text-center {{ $customer->is_active ? 'text-success' : 'text-danger' }}">
                                        {{ $customer->is_active ? 'Yes' : 'No' }}
                                    </td>
                                    <td class="text-right d-flex justify-content-end">
                                        <a href="{{ route('customer.edit', $customer->id) }}" type="button"
                                            class="btn btn-primary btn-sm me-1" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('customer.destroy', $customer->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this customer?')">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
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
@section('scripts')
    <script>
        function customerSearch() {
            const searchInput = document.getElementById('search-input').value.toLowerCase();
            const tableBody = document.getElementById('customer-table-body');
            const rows = tableBody.getElementsByTagName('tr');

            for (let row of rows) {
                const id = row.cells[0].textContent.toLowerCase();
                const name = row.cells[1].textContent.toLowerCase();
                const email = row.cells[2].textContent.toLowerCase();
                const phone = row.cells[3].textContent.toLowerCase();
                const address = row.cells[4].textContent.toLowerCase();
                if (id.includes(searchInput) || name.includes(searchInput) || email.includes(searchInput) || phone.includes(
                        searchInput) || address.includes(searchInput)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }
    </script>
@endsection
@endsection
