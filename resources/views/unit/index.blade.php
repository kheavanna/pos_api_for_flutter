@extends('layouts.app')
@section('title', 'Unit')
@section('unit-open', 'menu-open')
@section('unit-expanded', 'true')
@section('unit-show', 'show')
@section('unit', 'active')
@section('content')
<div class="card-header">
    <h3 class="card-title">{{ __('Unit') }}</h3>
</div>
<!-- Success Message Display -->

    <!-- Include SweetAlert2 CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <div class="d-flex justify-content-between align-items-center mb-1">
        <h3 style="margin-left: 20px;"></h3>
        <a href="{{ route('unit.add') }}" type="button" class="btn btn-primary" style="margin-right: 25px; border-radius: 100px;">
            <i class="bi bi-plus-lg"></i>
        </a>
    </div>
  {{-- messgae --}}
 @if (session('success'))
        <div class="alert alert-dismissible fade show" role="alert" style="width: 97%; margin-left: 20px; height: 100px; background-color: green; color: white;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card" style="width: 97%; margin-left: 20px;">
        <div class="card-body">
            <div class="mb-2 d-flex justify-content-end">
                <div style="width: 200px; position: relative;">
                    <input type="text" class="form-control" placeholder="Search..." id="search-input">
                    <button type="button" class="btn btn-primary btn-sm" style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" id="search-button" title="Search" onclick="UnitSearch()">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            <div class="col-xs-12">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover table_report" style="margin-bottom:5px;" id="unit-table">
                        <thead>
                            <tr>
                                <th class="text-left"   style=" background-color: #3561a4 !important; color: white; width: 40px;">{{ __('No') }}</th>
                                <th class="text-left"   style="background-color: #3561a4 !important; color: white;">{{ __('Name') }}</th>
                                <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('Note') }}</th>
                                <th class="text-center" style="background-color: #3561a4 !important; color: white;">{{ __('Active') }}</th>
                                <th class="text-right"  style="background-color: #3561a4 !important; color: white; width: 10px;">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody id="unit-table-body">
                            @foreach ($units as $i => $unit)
                                <tr>
                                    <td class="text-left">P00{{ $i + 1 }}</td>
                                    <td class="text-left">{{ $unit->name }}</td>
                                    <td class="text-center">{{ $unit->note ?? '-' }}</td>
                                    <td class="text-center {{ $unit->active ? 'text-success' : 'text-danger' }}">
                                        {{ $unit->active ? 'Yes' : 'No' }}
                                    </td>
                                    <td class="text-right d-flex justify-content-end">
                                        <a href="{{ route('unit.edit', $unit->id) }}" type="button" class="btn btn-primary btn-sm me-1" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('unit.destroy', $unit->id) }}" method="POST" style="display: inline;" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $units->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    @section('scripts')
        <script>
            // Handle delete confirmation with SweetAlert2
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Submit the form if confirmed
                            this.submit();
                        }
                    });
                });
            });

            // Display success/error messages from session
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @elseif(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: '{{ session('error') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif

            // AJAX form handling for create and update
            $(document).ready(function() {
                // Handle create form submission
                $('form').on('submit', function(e) {
                    if ($(this).hasClass('delete-form')) return;

                    e.preventDefault();
                    const form = $(this);
                    const url = form.attr('action');
                    const method = form.attr('method');
                    const data = form.serialize();

                    $.ajax({
                        url: url,
                        type: method,
                        data: data,
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.success,
                                timer: 3000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: xhr.responseJSON.error,
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }
                    });
                });
            });

            function UnitSearch() {
                const input = document.getElementById('search-input').value.toLowerCase();
                const rows = document.querySelectorAll('#unit-table-body tr');

                rows.forEach(row => {
                    const name        = row.cells[1].textContent.toLowerCase();
                    const note        = row.cells[2].textContent.toLowerCase();
                    const active      = row.cells[3].textContent.toLowerCase();
                    row.style.display = name.includes(input) || note.includes(input) || active.includes(input) ? '' : 'none';
                });
            }

            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            document.getElementById('search-input').addEventListener('input', debounce(UnitSearch, 300));
            document.getElementById('search-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    UnitSearch();
                }
            });
        </script>
    @endsection
@endsection
