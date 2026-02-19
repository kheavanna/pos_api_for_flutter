@extends('layouts.app')
@section('title', 'Products')
@section('product-open', 'menu-open')
@section('product-expanded', 'true')
@section('product-show', 'show')
@section('products', 'active')
@section('content')
<div class="card-header">
    <h3 class="card-title">{{ __('Products') }}</h3>
</div>
@if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="width: 97%; margin-left: 20px; margin-top: 10px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
<div class="d-flex justify-content-between align-items-center mb-1 mt-2">
    <h4 style="margin-left: 20px;"></h4>
    <a href="{{ route('product.create') }}" type="button" class="btn btn-primary" style="margin-right: 25px; border-radius: 100px;">
        <i class="bi bi-plus-lg"></i>
    </a>
</div>
<div class="card" style="width: 97%; margin-left: 20px;">
    <div class="card-body">
        <div class="mb-2 d-flex justify-content-end">
            <form id="search-form" method="GET" action="">
                <div style="width: 200px; position: relative;">
                    <input type="text" name="search" class="form-control" placeholder="Search..." id="search-input" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary btn-sm" style="position: absolute; top: 50%; right: 5px; transform: translateY(-50%);" title="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
        <div class="table-responsive ">
            <table class="table table-striped table-bordered table-hover table_report" id="product-table">
                <thead class="table-dark" style="background-color: #3561a4 !important;">
                    <tr>
                        <th style="background-color: #3561a4 !important; width: 3%;" class="text-white text-center">{{ __('image') }}</th>
                        <th style="background-color: #3561a4 !important;" class="text-white text-center">{{ __('Product Name') }}</th>
                        <th style="background-color: #3561a4 !important;" class="text-white text-center">{{ __('Category') }}</th>
                        <th style="background-color: #3561a4 !important;" class="text-white text-center">{{ __('Unit') }}</th>
                        <th style="background-color: #3561a4 !important;" class="text-white text-center">{{ __('Price') }}</th>
                        <th style="background-color: #3561a4 !important;" class="text-white text-center">{{ __('Qty') }}</th>
                        <th style="background-color: #3561a4 !important;" class="text-white text-center">{{ __('Stock') }}</th>
                        <th style="background-color: #3561a4 !important;" class="text-white text-center">{{ __('Status') }}</th>
                        <th style="background-color: #3561a4 !important; width: 9%; align-content: center" class="text-white text-center">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="products_list"></tbody>
            </table>
        </div>
            {{ $products->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="modalViewProduct" tabindex="-1" aria-labelledby="modalViewProductLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalViewProductLabel">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><strong>Name:</strong> <span id="view-name"></span></p>
                <p><strong>Category:</strong> <span id="view-category"></span></p>
                <p><strong>Unit:</strong> <span id="view-unit"></span></p>
                <p><strong>Price:</strong> <span id="view-price"></span></p>
                <p><strong>Quantity:</strong> <span id="view-qty"></span></p>
                <p><strong>Description:</strong> <span id="view-desc"></span></p>
                <p><strong>Status:</strong> <span id="view-status"></span></p>
                <p><strong>Image:</strong></p>
                <div id="view-image">
                    <img id="view-image-src" src="" alt="Product Image" class="d-block w-100" style="max-height: 200px;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> -->
<script>
$(document).ready(function() {
    loadProducts();

    $('#search-form').on('submit', function(e) {
        e.preventDefault();
        loadProducts();
    });
});

function loadProducts(page = 1) {
    let search = $('#search-input').val();
    $.ajax({
        url: "{{ route('product.list') }}",
        type: 'POST',
        data: { search: search, page: page, _token: "{{ csrf_token() }}" },
        dataType: 'json',
        success: function(response) {
            let products = response.data;
            let html = '';
            if (products.length === 0) {
                html = '<tr><td colspan="9" class="text-center text-danger">No Products found.</td></tr>';
            } else {
                $.each(products, function(index, product) {
                    let imageHtml = product.image
                        ? `<img src="{{ asset('storage') }}/${product.image}" alt="${product.name}" style="width: 25px; height: 25px; object-fit: cover;" />`
                        : `<img src="{{ asset('products/image-no.jpg') }}" alt="No Image" style="width: 40px; height: 40px; object-fit: cover;" />`;

                    html += `
                        <tr id="product-${product.id}">
                            <td>${imageHtml}</td>
                            <td>${product.name}</td>
                            <td>${product.category ? product.category.name : 'N/A'}</td>
                            <td>${product.unit ? product.unit.name : 'N/A'}</td>
                            <td>$${parseFloat(product.price).toFixed(2)}</td>
                            <td>${product.qty}</td>
                            <td><span class="text-light p-1 badge ${product.qty > 0 ? 'bg-success' : 'bg-danger'}">
                                ${product.qty > 0 ? 'In Stock' : 'Out of Stock'}
                            </span></td>
                            <td><span class="text-light badge ${product.active ? 'bg-success' : 'bg-danger'} p-1">
                                ${product.active ? 'Active' : 'Inactive'}
                            </span></td>
                            <td style="display: flex; gap: 5px;">
                                <button onclick="ProductView(${product.id})" type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalViewProduct">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button onclick="ProductEdit(${product.id})" type="button" class="btn btn-info btn-sm">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button onclick="ProductDelete(${product.id})" type="button" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }
            $('.products_list').html(html);

            // Basic pagination (can be enhanced)
            let pagination = response.pagination;
            let paginationHtml = '';
            if (pagination.last_page > 1) {
                paginationHtml = `
                    <nav>
                        <ul class="pagination">
                            <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                                <a class="page-link" href="#" onclick="loadProducts(${pagination.current_page - 1})">Previous</a>
                            </li>`;
                for (let i = 1; i <= pagination.last_page; i++) {
                    paginationHtml += `
                        <li class="page-item ${pagination.current_page === i ? 'active' : ''}">
                            <a class="page-link" href="#" onclick="loadProducts(${i})">${i}</a>
                        </li>`;
                }
                paginationHtml += `
                            <li class="page-item ${pagination.current_page === pagination.last_page ? 'disabled' : ''}">
                                <a class="page-link" href="#" onclick="loadProducts(${pagination.current_page + 1})">Next</a>
                            </li>
                        </ul>
                    </nav>`;
            }
            $('#pagination').html(paginationHtml);
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message || 'Failed to load products.',
            });
        }
    });
}

const ProductRefresh = () => {
    $('#search-input').val('');
    loadProducts();
};

const ProductView = (id) => {
    $.ajax({
        type: "POST",
        url: "{{ route('product.data') }}",
        data: { id: id, _token: "{{ csrf_token() }}" },
        dataType: "json",
        success: function(response) {
            if (response.status === 200) {
                let product = response.data;
                $('#view-name').text(product.name);
                $('#view-category').text(product.category ? product.category.name : 'N/A');
                $('#view-unit').text(product.unit ? product.unit.name : 'N/A');
                $('#view-price').text('$' + parseFloat(product.price).toFixed(2));
                $('#view-qty').text(product.qty);
                $('#view-desc').text(product.desc || 'N/A');
                $('#view-status').text(product.active ? 'Active' : 'Inactive');

                let imageHtml = product.image
                    ? `<img src="{{ asset('storage') }}/${product.image}" alt="${product.name}" class="d-block w-100" style="max-height: 200px; object-fit: contain;">`
                    : `<img src="{{ asset('product/image-no.jpg') }}" alt="No Image" class="d-block w-100" style="max-height: 200px; object-fit: contain;">`;
                $('#view-image').html(imageHtml);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Product not found.',
                });
            }
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message || 'Failed to communicate with the server.',
            });
        }
    });
};

const ProductEdit = (id) => {
    window.location.href = "{{ url('product/edit') }}/" + id;
};

const ProductDelete = (id) => {
    Swal.fire({
        title: 'Are you sure?',
        text: "តើអ្នកចង់លុបផលិតទេ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                url: "{{ route('product.destroy') }}",
                data: { id: id, _token: "{{ csrf_token() }}" },
                dataType: "json",
                success: function(response) {
                    if (response.status === 200) {
                        Swal.fire({
                            icon: 'success',
                            title: 'លុបទទួលបានជោគជ័យ !',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $(`#product-${id}`).remove();
                        if ($('.products_list tr').length === 0) {
                            loadProducts();
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Something went wrong.',
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Failed to communicate with the server.',
                    });
                }
            });
        }
    });
};
</script>
@endsection
