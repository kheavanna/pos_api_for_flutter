@extends('layouts.app')

@section('title', __('Users'))
@section('user-open', 'menu-open')
@section('user-expanded', 'true')
@section('user-show', 'show')
@section('user', 'active')
@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<br>
    <div class="d-flex justify-content-between align-items-center mb-1">
        <h3 style="margin-left: 20px;">{{ __('Users') }}</h3>
        <a href="{{ route('users.create') }}" type="button" class="btn btn-primary" style="margin-right: 25px; border-radius: 100px;">
            <i class="bi bi-plus-lg"></i>
        </a>
    </div>

    <div class="card" style="width: 97%; margin-left: 20px;">
        <div class="card-body">
            <div class="mb-2 d-flex justify-content-end">
                <div style="width: 200px; position: relative;">
                    <input type="text" class="form-control" placeholder="{{ __('Search') }}..." id="search-input">
                    <button type="button" class="btn btn-primary btn-sm" style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" id="search-button" title="{{ __('Search') }}" onclick="UserSearch()">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            <div class="col-xs-12">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover table_report" style="margin-bottom:5px;" id="user-table">
                        <thead>
                            <tr>
                                <th class="text-left" style=" background-color: #3561a4 !important;); color: white; width: 40px;">{{ __('No') }}</th>
                                <th class="text-left" style=" background-color: #3561a4 !important;); color: white;">{{ __('Name') }}</th>
                                <th class="text-center" style=" background-color: #3561a4 !important;); color: white;">{{ __('Email') }}</th>
                                <th class="text-right" style=" background-color: #3561a4 !important;); color: white; width: 10px;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="user-table-body">
                            @foreach ($users as $i => $user)
                                <tr>
                                    <td class="text-left">U00{{ $i + 1 }}</td>
                                    <td class="text-left">{{ $user->name }}</td>
                                    <td class="text-center">{{ $user->email }}</td>
                                    <td class="text-right d-flex justify-content-end">
                                        <a href="{{ route('users.edit', $user->id) }}" type="button" class="btn btn-primary btn-sm me-1" title="{{ __('Edit') }}">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        @if ($user->email !== 'kheavanna@gmail.com')
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: inline;" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="{{ __('Delete') }}">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                          <div>
                            {{ $users->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
                        </div>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @section('scripts')
        <script>
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: '{{ __('confirm_delete') }}',
                        text: "{{ __('cannot_revert') }}",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: '{{ __('Yes, delete it') }}',
                        cancelButtonText: '{{ __('Cancel') }}'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });

            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '{{ __('Success') }}',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @elseif(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('Error') }}',
                    text: '{{ session('error') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif

            function UserSearch() {
                const input = document.getElementById('search-input').value.toLowerCase();
                const rows = document.querySelectorAll('#user-table-body tr');

                rows.forEach(row => {
                    const name = row.cells[1].textContent.toLowerCase();
                    const email = row.cells[2].textContent.toLowerCase();
                    row.style.display = name.includes(input) || email.includes(input) ? '' : 'none';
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

            document.getElementById('search-input').addEventListener('input', debounce(UserSearch, 300));
            document.getElementById('search-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    UserSearch();
                }
            });
        </script>
    @endsection
@endsection
