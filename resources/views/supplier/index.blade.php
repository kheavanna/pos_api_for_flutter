@extends('layouts.app')
@section('title', 'Suppliers')
@section('unit-open', 'menu-open')
@section('unit-expanded', 'true')
@section('unit-show', 'show')
@section('unit', 'active')
@section('content')
<br>
<div class="d-flex justify-content-between align-items-center mb-1">
    <h3 style="margin-left: 20px;">{{ __('Supplier') }}</h3>
    <a href="{{ route('supplier.create') }}" type="button" class="btn btn-primary" style="margin-right: 25px; border-radius: 100px;">
        <i class="bi bi-plus-lg"></i>
    </a>
</div>
<div class="card" style="width: 97%; margin-left: 20px;">
    {{-- message --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="card-body">
        <form method="GET" action="{{ route('supplier.index') }}" class="mb-2 d-flex justify-content-end">
            <div style="width: 200px; position: relative;">
                <input type="text" name="search" class="form-control" placeholder="Search..." id="search-input" value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-sm" style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" title="Search">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
        <div class="col-xs-12">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover table_report" style="margin-bottom:5px;" id="supplier-table">
                    <thead>
                        <tr>
                            <th class="text-left" style="background-color: #3561a4 !important; color: white;">{{ __('ID') }}</th>
                            <th class="text-left" style="background-color: #3561a4 !important; color: white;">{{ __('Name') }}</th>
                            <th class="text-left" style="background-color: #3561a4 !important; color: white;">{{ __('Email') }}</th>
                            <th class="text-left" style="background-color: #3561a4 !important; color: white;">{{ __('Phone') }}</th>
                            <th class="text-left" style="background-color: #3561a4 !important; color: white;">{{ __('Address') }}</th>
                            <th class="text-right" style="background-color: #3561a4 !important; color: white;">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody id="supplier-table-body">
                        @foreach ($suppliers as $i => $supplier)
                            <tr>
                                <td class="text-left">P00{{ $i + 1  }}</td>
                                <td class="text-left">{{ $supplier->name }}</td>
                                <td class="text-left">{{ $supplier->email }}</td>
                                <td class="text-left">{{ $supplier->phone ?? 'N/A' }}</td>
                                <td class="text-left">{{ $supplier->address ?? 'N/A' }}</td>
                                <td class="text-right d-flex justify-content-end">
                                    <a href="{{ route('supplier.edit', $supplier->id) }}" type="button" class="btn btn-primary btn-sm me-1" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete?')">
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
        function supplierSearch() {
            const searchInput = document.getElementById('search-input').value.toLowerCase();
            const tableBody = document.getElementById('supplier-table-body');
            const rows = tableBody.getElementsByTagName('tr');

            for (let row of rows) {
                const id = row.cells[0].textContent.toLowerCase();
                const name = row.cells[1].textContent.toLowerCase();
                const email = row.cells[2].textContent.toLowerCase();
                const phone = row.cells[3].textContent.toLowerCase();
                const address = row.cells[4].textContent.toLowerCase();
                if (id.includes(searchInput) || name.includes(searchInput) || email.includes(searchInput) || phone.includes(searchInput) || address.includes(searchInput)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }
    </script>
@endsection
@endsection

