@extends('layouts.app')
@section('title', 'Create Product')
@section('product-open', 'menu-open')
@section('product-expanded', 'true')
@section('product-show', 'show')
@section('products', 'active')

@section('content')
 @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="width: 97%; margin-left: 20px; margin-top: 10px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
<div class="card" style="width: 97%; margin-left: 20px; margin-top: 10px;">
    <div class="card-body">
        <h3>{{ __('Create Product') }}</h3>
        <form id="formCreateProduct" action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="name" class="form-label">{{ __('Product Name') }}</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">{{ __('Category') }}</label>
                        <select class="form-control @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="unit_id" class="form-label">{{ __('Unit') }}</label>
                        <select class="form-control @error('unit_id') is-invalid @enderror" id="unit_id" name="unit_id" required>
                            <option value="">Select Unit</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>{{ $unit->name }}</option>
                            @endforeach
                        </select>
                        @error('unit_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="desc" class="form-label">{{ __('Description') }}</label>
                        <input type="text" class="form-control @error('desc') is-invalid @enderror" id="desc" name="desc" value="{{ old('desc') }}" required>
                        @error('desc')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="price" class="form-label">{{ __('Price') }}</label>
                        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="qty" class="form-label">{{ __('Quantity') }}</label>
                        <input type="number" class="form-control @error('qty') is-invalid @enderror" id="qty" name="qty" value="{{ old('qty') }}" required>
                        @error('qty')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="image" class="form-label">{{ __('image') }}</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="show-image row"></div>
                </div>
                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="active" class="form-label">{{ __('Active') }}</label>
                        <select class="form-control @error('active') is-invalid @enderror" id="active" name="active">
                            <option value="1" {{ old('active', 1) == 1 ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ old('active', 1) == 0 ? 'selected' : '' }}>No</option>
                        </select>
                        @error('active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            <a href="{{ route('product.index') }}" class="btn btn-danger">{{ __('Cancel') }}</a>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#category_id').select2({
        placeholder: 'Select Category',
        allowClear: true,
    });
    $('#unit_id').select2({
        placeholder: 'Select Unit',
        allowClear: true,
    });

    $('#image').on('change', function() {
        ProductUpload('#formCreateProduct');
    });

    $('#formCreateProduct').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            type: "POST",
            url: "{{ route('product.store') }}",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(response) {
                if (response.status === 200) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = "{{ route('product.index') }}";
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Something went wrong.',
                    });
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors || {};
                let errorMessage = xhr.responseJSON?.message || 'Failed to save product.';
                let errorHtml = '<ul>';
                $.each(errors, function(key, value) {
                    errorHtml += `<li>${value[0]}</li>`;
                });
                errorHtml += '</ul>';
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: errorHtml || errorMessage,
                });
            }
        });
    });
});

const ProductUpload = (form) => {
    let payloads = new FormData($(form)[0]);
    $.ajax({
        type: "POST",
        url: "{{ route('product.upload') }}",
        data: payloads,
        dataType: "json",
        contentType: false,
        processData: false,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.status === 200) {
                Swal.fire({
                    icon: 'success',
                    title: 'Image Uploaded',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                let image = response.image;
                let img = `
                    <div class="col-lg-4 col-md-6 col-12 mb-3 image-container">
                        <input type="hidden" name="image_upload" value="${image}">
                        <img class="w-50" src="{{ asset('storage') }}/${image}" alt="Product Image">
                        <button onclick="ProductCancelImage(this, '${image}')" type="button" class="btn btn-danger btn-sm">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                `;
                $('.show-image').html(img);
                $('#image').val('');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Failed to upload image.',
                });
            }
        },
        error: function(xhr) {
            let errors = xhr.responseJSON?.errors || {};
            let errorMessage = xhr.responseJSON?.message || 'Failed to upload image.';
            let errorHtml = '<ul>';
            $.each(errors, function(key, value) {
                errorHtml += `<li>${value[0]}</li>`;
            });
            errorHtml += '</ul>';
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                html: errorHtml || errorMessage,
            });
        }
    });
};

const ProductCancelImage = (e, image) => {
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to cancel this image?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, cancel it!',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                url: "{{ route('product.cancel') }}",
                data: { image: image, _token: "{{ csrf_token() }}" },
                dataType: "json",
                success: function(response) {
                    if (response.status === 200) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Image Removed',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $(e).closest('.image-container').remove();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Failed to remove image.',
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
