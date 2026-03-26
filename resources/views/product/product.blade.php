@extends('layouts.app')
@section('title', 'Products')
@section('content')
    <div class="card-header bg-white border-0 mt-3">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold text-primary"><i class="bi bi-box-seam me-2"></i>{{ __('Products') }}</h3>
            <a href="{{ route('product.create') }}" class="btn btn-primary shadow-sm" style="border-radius: 50px;">
                <i class="bi bi-plus-lg me-1"></i> {{ __('Add New') }}
            </a>
        </div>
    </div>
    <div class="card shadow-sm border-0 mx-3 mt-2">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-8"></div>
                <div class="col-md-12">
                    <div class="input-group">
                        <input type="text" id="search-input" class="form-control border-end-0"
                            placeholder="ស្វែងរកផលិតផល...">
                        <button type="button" onclick="loadProducts()" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="product-table">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th class="text-center" style="width: 70px; background-color: #15646f; color:azure">
                                {{ __('Image') }}</th>
                            <th style="background-color: #15646f; color:azure">{{ __('Product Name') }}</th>
                            <th class="text-center" style="background-color: #15646f; color:azure">{{ __('Category') }}</th>
                            <th class="text-center" style="background-color: #15646f; color:azure">{{ __('Unit') }}</th>
                            <th class="text-end" style="background-color: #15646f; color:azure">{{ __('Cost') }}</th>
                            <th class="text-end" style="background-color: #15646f; color:azure">{{ __('Price') }}</th>
                            <th class="text-center" style="background-color: #15646f; color:azure">{{ __('Qty') }}</th>
                            <th class="text-center" style="background-color: #15646f; color:azure">{{ __('desction') }}
                            </th>
                            <th class="text-center" style="background-color: #15646f; color:azure">{{ __('Status') }}</th>
                            <th class="text-center" style="width: 140px; background-color: #15646f; color:azure"">
                                {{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="products_list"></tbody>
                </table>
            </div>
            <div id="pagination-container" class="mt-4 d-flex justify-content-center"></div>
        </div>
    </div>
@endsection

@section('scripts')

    <script>
        window.APP_URL = "{{ url('/') }}";
        $(document).ready(function() {
            loadProducts();
            let timer;
            $('#search-input').on('keyup', function() {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    loadProducts();
                }, 500);
            });
        });

        function loadProducts(page = 1) {
            let search = $('#search-input').val();
            let tbody = $('.products_list');
            $.ajax({
                url: "{{ route('product.list') }}",
                type: 'POST',
                data: {
                    search: search,
                    page: page,
                    perPage: 15,
                    _token: "{{ csrf_token() }}"
                },
                beforeSend: function() {
                    tbody.html(
                        '<tr><td colspan="8" class="text-center"><div class="spinner-border spinner-border-sm text-primary"></div> កំពុងទាញ...</td></tr>'
                    );
                },
                success: function(response) {
                    if (response.status === 200) {
                        let html = '';
                        if (response.data.length === 0) {
                            tbody.html(
                                '<tr><td colspan="8" class="text-center text-muted">មិនមានទិន្នន័យទេ</td></tr>'
                            );
                            return;
                        }
                        response.data.forEach(product => {
                            let baseUrl = window.APP_URL; 
                            let imagePath = product.image ? 
                                `${baseUrl}/${product.image}` : 
                                `${baseUrl}/imaga/image-no.jpg`;
                            let noImage = `${baseUrl}/imaga/image-no.jpg`;
                            let statusBadge = product.active ?
                                '<span class="badge bg-success text-white">Active</span>' :
                                '<span class="badge bg-danger text-white">Inactive</span>';
                            html += `
                            <tr>
                               <td class="text-center">
                                    <img src="${imagePath}"
                                        class="rounded border"
                                        width="45"
                                        height="45"
                                        style="object-fit: cover;"
                                        onerror="this.onerror=null; this.src='${noImage}';">
                                </td>
                                <td>
                                    <div class="fw-bold">${product.name}</div>
                                </td>
                                <td class="text-center">${product.category ? product.category.name : '-'}</td>
                                <td class="text-center">${product.unit ? product.unit.name : '-'}</td>
                                <td class="text-end fw-bold text-primary">$${parseFloat(product.cost).toFixed(2)}</td>
                                <td class="text-end fw-bold text-primary">$${parseFloat(product.price).toFixed(2)}</td>
                                <td class="text-center">${product.qty ?? 0}</td>
                                <td class="text-center">${product.desc}</td>
                                <td class="text-center">${statusBadge}</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                       <button onclick="ProductEdit(${product.id})" class="btn btn-sm btn-outline-info"><i class="bi bi-pencil"></i></button>
                                        <button onclick="deleteProduct(${product.id})" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>`;
                        });
                        tbody.html(html);
                        renderPagination(response.pagination);
                    }
                }
            });
        }

        function renderPagination(meta) {
            if (!meta || meta.last_page <= 1) {
                $('#pagination-container').html('');
                return;
            }
            let html = '<nav><ul class="pagination pagination-sm">';
            for (let i = 1; i <= meta.last_page; i++) {
                html += `<li class="page-item ${meta.current_page === i ? 'active' : ''}">
                            <a class="page-link" href="javascript:void(0)" onclick="loadProducts(${i})">${i}</a>
                         </li>`;
            }
            html += '</ul></nav>';
            $('#pagination-container').html(html);
        }

        function ProductEdit(id) {
            window.location.href = window.APP_URL + '/product/edit/' + id;
        }

        function deleteProduct(id) {
            Swal.fire({
                title: 'លុបផលិតផល?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'យល់ព្រម',
                cancelButtonText: 'បោះបង់'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ url('product/destroy') }}/" + id,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function() {
                            loadProducts();
                        }
                    });
                }
            });
        }
    </script>
@endsection
