@extends('layouts.app')
@section('title', 'Categories')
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
        <a href="{{ route('category.create') }}" class="btn btn-primary" style="margin-right: 25px; border-radius: 100px;">
            <i class="bi bi-plus-lg"></i>
        </a>
    </div>

    <div class="card" style="width: 97%; margin-left: 20px;">
        <div class="card-body">
            <div class="mb-2 d-flex justify-content-end">
                <div style="width: 250px; position: relative;">
                    <input type="text" class="form-control" placeholder="ស្វែងរកទីនេះ..." id="search-input">
                    <button type="button" class="btn btn-primary btn-sm"
                        style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" id="search-button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover" id="category-table">
                    <thead>
                        <tr>
                            <th style="background-color: #15646f !important; color: white; width: 50px;">{{ __('Image') }}
                            </th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Code') }}</th>
                            <th style="background-color: #15646f !important; color: white;">{{ __('Category') }}</th>
                            <th class="text-center" style="background-color: #15646f !important; color: white;">
                                {{ __('Active') }}</th>
                            <th class="text-end" style="background-color: #15646f !important; color: white; width: 100px;">
                                {{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody id="category-table-body">
                        {{-- ទិន្នន័យនឹងបង្ហាញនៅទីនេះ --}}
                        @foreach ($categories as $category)
                            {{-- ប្តូរពី $categorys មក $categories --}}
                            <tr id="row-{{ $category->id }}">
                                <td><img src="{{ asset('/imaga/image-no.jpg') }}" width="40"></td>
                                <td>{{ $category->code }}</td>
                                <td>{{ $category->name }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $category->active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $category->active ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('category.edit', $category->id) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm"
                                        onclick="deleteCategory({{ $category->id }})">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-2">
                    {{ $categories->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // ១. មុខងារ Search (Live Search)
        $(document).ready(function() {
            $('#search-input').on('keyup', function() {
                let value = $(this).val().toLowerCase();
                $("#category-table-body tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });

        // ២. មុខងារ Delete ជាមួយ SweetAlert2 & AJAX
        function deleteCategory(id) {
            Swal.fire({
                title: 'តើអ្នកប្រាកដទេ?',
                text: "ទិន្នន័យប្រភេទផលិតផលនេះនឹងត្រូវលុប!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'យល់ព្រមលុប',
                cancelButtonText: 'បោះបង់'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ url('category/delete') }}/" + id, // ផ្ទៀងផ្ទាត់ជាមួយ routes/web.php
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            Swal.fire('ជោគជ័យ!', 'ទិន្នន័យត្រូវបានលុប។', 'success');
                            $(`#row-${id}`).remove(); // លុប Row ចេញពី Table ដោយមិនបាច់ Refresh
                        },
                        error: function(xhr) {
                            Swal.fire('កំហុស!', 'មិនអាចលុបទិន្នន័យបានទេ។', 'error');
                        }
                    });
                }
            });
        }
    </script>
@endsection
