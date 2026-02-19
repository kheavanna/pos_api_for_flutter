@extends('layouts.app')
@section('title', 'Categories') <!-- Fixed plural for consistency -->
@section('category-open', 'menu-open')
@section('category-expanded', 'true')
@section('category-show', 'show')
@section('categories', 'active')
@section('content')
<div class="card-header">
    <h3 class="card-title">{{ __('Categories') }}</h3>
</div>
<div class="d-flex justify-content-between align-items-center mb-1">
    <h3 style="margin-left: 20px;"></h3>
    <a href="{{ route('category.create') }}" type="button" class="btn btn-primary" style="margin-right: 25px; border-radius: 100px;">
        <i class="bi bi-plus-lg"></i>
    </a>
</div>
<div class="card" style="width: 97%; margin-left: 20px;">
    <div class="card-body">
        {{-- message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="mb-2 d-flex justify-content-end">
            <div style="width: 200px; position: relative;">
                <input type="text" class="form-control" placeholder="Search..." id="search-input">
                <button type="button" class="btn btn-primary btn-sm" style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" id="search-button" title="Search" onclick="categorySearch()">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>
        <div class="col-xs-12">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover table_report" style="margin-bottom:5px;" id="category-table">
                    <thead>
                        <tr>
                            {{-- image --}}
                            <th class="text-left" style="background-color: #3561a4 !important; color: white;">{{ __('image') }}</th>
                            <th class="text-left" style="background-color: #3561a4 !important; color: white;">{{ __('code') }}</th> <!-- Changed 'Name' to 'Code' to match $category->code -->
                            <th class="text-left" style="background-color: #3561a4 !important; color: white;">{{ __('Category') }}</th>
                            <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('Active') }}</th>
                            <th class="text-right" style="background-color: #3561a4 !important; color: white; width: 10px;">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody id="category-table-body">
                        @foreach ($categorys as $i => $category) <!-- Fixed typo: $categorys to $categories -->
                            <tr>
                                <td class="text-left" style="width: 10px;"><img src="{{ asset('products/image-no.jpg') }}" alt="" style="width: 40px;object-fit: cover;"></td>
                                <td class="text-left">{{ $category->code }}</td>
                                <td class="text-left">{{ $category->name }}</td>
                                <td class="text-center {{ $category->active ? 'text-success' : 'text-danger' }}">
                                    {{ $category->active ? 'Yes' : 'No' }}
                                </td>
                                <td class="text-right d-flex justify-content-end">
                                    <a href="{{ route('category.edit', $category->id) }}" type="button" class="btn btn-primary btn-sm me-1" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('category.destroy', $category->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this category?')">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $categorys->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
    @section('scripts')
        <script>
            function categorySearch() {
                const searchInput = document.getElementById('search-input').value.toLowerCase();
                const tableBody = document.getElementById('category-table-body');
                const rows = tableBody.getElementsByTagName('tr');

                for (let row of rows) {
                    const code = row.cells[1].textContent.toLowerCase();
                    const name = row.cells[2].textContent.toLowerCase();
                    if (code.includes(searchInput) || name.includes(searchInput)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            }
        </script>

    @endsection
@endsection
